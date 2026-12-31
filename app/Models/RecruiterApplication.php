<?php
require_once __DIR__ . '/../../config/Database.php';

class RecruiterApplication
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function company(int $user): array|false
    {
        $stmt = $this->db->prepare(
            "SELECT c.id_company, c.nom_entreprise
             FROM companies c JOIN users u ON u.id_user = c.id_user
             WHERE u.id_user = :user AND u.id_role = 2 AND u.statut = 'Actif'"
        );
        $stmt->execute(['user' => $user]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function received(int $owner, int $company): array
    {
        $stmt = $this->db->prepare(
            "SELECT a.id_offer, a.id_student, a.statut, a.date_candidature,
                    a.lettre_motivation, a.cv, o.titre, o.type_offre,
                    u.nom, u.prenom, u.email, s.filiere, s.niveau_etude
             FROM applications a
             JOIN internship_offers o ON o.id_offer = a.id_offer
             JOIN student_profiles s ON s.id_student = a.id_student
             JOIN users u ON u.id_user = s.id_user
             WHERE o.id_author = :owner AND o.id_company = :company
             ORDER BY a.date_candidature DESC"
        );
        $stmt->execute(['owner' => $owner, 'company' => $company]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function cv(int $owner, int $company, int $offer, int $student): ?string
    {
        $stmt = $this->db->prepare(
            "SELECT a.cv FROM applications a
             JOIN internship_offers o ON o.id_offer = a.id_offer
             WHERE o.id_author = :owner AND o.id_company = :company
             AND a.id_offer = :offer AND a.id_student = :student"
        );
        $stmt->execute([
            'owner' => $owner, 'company' => $company,
            'offer' => $offer, 'student' => $student
        ]);
        $cv = $stmt->fetchColumn();
        return is_string($cv) ? $cv : null;
    }

    public function changeStatus(
        int $owner, int $company, int $offer, int $student, string $status
    ): void {
        $allowed = ['En cours d examen', 'Entretien', 'Acceptée', 'Refusée'];
        if (!in_array($status, $allowed, true)) {
            throw new DomainException('Statut non autorisé.');
        }

        $this->db->beginTransaction();
        try {
            $q = $this->db->prepare(
                "SELECT nombre_postes, places_occupees, statut
                 FROM internship_offers
                 WHERE id_offer = :offer AND id_author = :owner
                 AND id_company = :company FOR UPDATE"
            );
            $q->execute(['offer' => $offer, 'owner' => $owner, 'company' => $company]);
            $off = $q->fetch(PDO::FETCH_ASSOC);
            if (!$off) {
                throw new DomainException('Cette offre ne vous appartient pas.');
            }

            $q = $this->db->prepare(
                "SELECT statut FROM applications WHERE id_offer = :offer
                 AND id_student = :student FOR UPDATE"
            );
            $q->execute(['offer' => $offer, 'student' => $student]);
            $old = $q->fetchColumn();
            if (!in_array($old, ['En attente', 'En cours d examen', 'Entretien'], true)) {
                throw new DomainException('Cette candidature est introuvable ou déjà traitée.');
            }
            if ($status === 'Acceptée') {
                if ($off['statut'] !== 'Active') {
                    throw new DomainException('L’offre doit être active pour accepter une candidature.');
                }
                if ((int)$off['places_occupees'] >= (int)$off['nombre_postes']) {
                    throw new DomainException('Tous les postes sont occupés.');
                }
            }

            $q = $this->db->prepare(
                "UPDATE applications SET statut = :status
                 WHERE id_offer = :offer AND id_student = :student"
            );
            $q->execute(['status' => $status, 'offer' => $offer, 'student' => $student]);

            if ($status === 'Acceptée') {
                // Ne compte pas deux fois une place si un trigger l'a déjà réservée.
                $q = $this->db->prepare(
                    "UPDATE internship_offers
                     SET places_occupees = GREATEST(places_occupees, :minimum)
                     WHERE id_offer = :offer"
                );
                $q->execute(['minimum' => (int)$off['places_occupees'] + 1, 'offer' => $offer]);
            }

            $this->db->commit();
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }
}