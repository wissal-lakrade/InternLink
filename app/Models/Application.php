<?php

require_once __DIR__ . '/../../config/database.php';

class Application
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function getStudentId(int $idUser): ?int
    {
        $sql = "SELECT id_student
                FROM student_profiles
                WHERE id_user = :id_user";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id_user' => $idUser]);

        $id = $stmt->fetchColumn();

        return $id !== false ? (int) $id : null;
    }

    public function hasApplied(int $idOffer, int $idStudent): bool
    {
        $sql = "SELECT 1 FROM applications
                WHERE id_offer = :id_offer
                AND id_student = :id_student";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            'id_offer' => $idOffer,
            'id_student' => $idStudent
        ]);

        return $stmt->fetchColumn() !== false;
    }

    public function create(
        int $idOffer,
        int $idStudent,
        string $lettre,
        ?string $cv = null
    ): bool {
        $sql = "INSERT INTO applications
                    (id_offer, id_student, lettre_motivation, cv)
                SELECT o.id_offer, :id_student, :lettre, :cv
                FROM internship_offers o
                WHERE o.id_offer = :id_offer
                AND o.statut = 'Active'
                AND o.places_occupees < o.nombre_postes
                AND (o.date_limite IS NULL
                     OR o.date_limite >= CURRENT_DATE)
                ON CONFLICT (id_offer, id_student)
                DO NOTHING";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            'id_offer' => $idOffer,
            'id_student' => $idStudent,
            'lettre' => $lettre,
            'cv' => $cv
        ]);

        return $stmt->rowCount() === 1;
    }
    public function getAppliedOfferIds(int $idStudent): array
{
    $sql = "SELECT id_offer
            FROM applications
            WHERE id_student = :id_student";

    $stmt = $this->db->prepare($sql);

    $stmt->execute([
        'id_student' => $idStudent
    ]);

    return array_map(
        'intval',
        $stmt->fetchAll(PDO::FETCH_COLUMN)
    );
}
public function getStudentApplications(int $idStudent): array
{
    $sql = "SELECT a.*,
                   o.titre,
                   o.type_offre,
                   o.domaine,
                   o.lieu,
                   o.mode_travail,
                   c.nom_entreprise,
                   u.nom AS auteur_nom,
                   u.prenom AS auteur_prenom
            FROM applications a
            JOIN internship_offers o
                ON a.id_offer = o.id_offer
            LEFT JOIN companies c
                ON o.id_company = c.id_company
            JOIN users u
                ON o.id_author = u.id_user
            WHERE a.id_student = :id_student
            ORDER BY a.date_candidature DESC";

    $stmt = $this->db->prepare($sql);

    $stmt->execute([
        'id_student' => $idStudent
    ]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
}