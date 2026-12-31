<?php
require_once __DIR__ . '/../../config/Database.php';

class CoordinatorOffer
{
    private PDO $db;
    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function coordinator(int $id): array|false
    {
        $q = $this->db->prepare("SELECT id_user, nom, prenom FROM users
                                WHERE id_user = :id AND id_role = 4 AND statut = 'Actif'");
        $q->execute(['id'=>$id]);
        return $q->fetch(PDO::FETCH_ASSOC);
    }

    public function allOffers(): array
    {
        $q = $this->db->query("SELECT o.id_offer, o.titre, o.description, o.type_offre,
               o.domaine, o.lieu, o.mode_travail, o.nombre_postes, o.places_occupees,
               o.date_publication, o.date_limite, o.statut, o.source_type,
               u.nom, u.prenom, c.nom_entreprise,
               (SELECT COUNT(*) FROM applications a WHERE a.id_offer=o.id_offer) AS total_candidatures
               FROM internship_offers o JOIN users u ON u.id_user=o.id_author
               LEFT JOIN companies c ON c.id_company=o.id_company
               ORDER BY CASE WHEN o.statut='En attente' THEN 0 ELSE 1 END, o.date_publication DESC");
        return $q->fetchAll(PDO::FETCH_ASSOC);
    }

    public function rejectionStatus(): string
    {
        $q = $this->db->query("SELECT pg_get_constraintdef(oid) FROM pg_constraint
                 WHERE conrelid='internship_offers'::regclass AND contype='c'");
        foreach ($q->fetchAll(PDO::FETCH_COLUMN) as $definition) {
            if (stripos($definition, 'statut') === false) {
                continue;
            }
            preg_match_all("/'((?:[^']|'')*)'/", $definition, $matches);
            foreach ($matches[1] as $value) {
                if (preg_match('/^(refus|rejet)/i', $value)) {
                    return str_replace("''", "'", $value);
                }
            }
        }
        return 'Refusée';
    }

    public function decide(int $offer, string $decision): bool
    {
        if (!in_array($decision, ['approve','reject'], true)) {
            return false;
        }
        $status = $decision === 'approve' ? 'Active' : $this->rejectionStatus();
        $q = $this->db->prepare("UPDATE internship_offers SET statut = :status,
                date_modification = CURRENT_TIMESTAMP
                WHERE id_offer = :id AND statut = 'En attente'");
        $q->execute(['id'=>$offer,'status'=>$status]);
        return $q->rowCount() === 1;
    }
}