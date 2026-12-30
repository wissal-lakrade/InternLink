<?php

require_once __DIR__ . '/../../config/database.php';

class Offer
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function getAvailableOffers(array $filters = []): array
    {
        $sql = "SELECT o.*,
                       c.nom_entreprise,
                       u.nom AS auteur_nom,
                       u.prenom AS auteur_prenom,
                       (o.nombre_postes - o.places_occupees)
                       AS places_disponibles
                FROM internship_offers o
                LEFT JOIN companies c
                    ON o.id_company = c.id_company
                JOIN users u
                    ON o.id_author = u.id_user
                WHERE o.statut = 'Active'
                AND o.places_occupees < o.nombre_postes
                AND (o.date_limite IS NULL
                     OR o.date_limite >= CURRENT_DATE)";

        $params = [];

        if (!empty($filters['recherche'])) {
            $sql .= " AND (
                o.titre ILIKE :mot1
                OR o.description ILIKE :mot2
                OR c.nom_entreprise ILIKE :mot3
            )";

            $mot = '%' . $filters['recherche'] . '%';

            $params['mot1'] = $mot;
            $params['mot2'] = $mot;
            $params['mot3'] = $mot;
        }

        if (!empty($filters['type'])) {
            $sql .= " AND o.type_offre = :type";
            $params['type'] = $filters['type'];
        }

        if (!empty($filters['domaine'])) {
            $sql .= " AND o.domaine = :domaine";
            $params['domaine'] = $filters['domaine'];
        }

        if (!empty($filters['ville'])) {
            $sql .= " AND o.lieu = :ville";
            $params['ville'] = $filters['ville'];
        }

        if (!empty($filters['mode'])) {
            $sql .= " AND o.mode_travail = :mode";
            $params['mode'] = $filters['mode'];
        }

        $sql .= " ORDER BY o.date_publication DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}