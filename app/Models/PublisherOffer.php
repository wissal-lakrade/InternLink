<?php

require_once __DIR__ . '/../../config/Database.php';

class PublisherOffer
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function getPublisher(int $idUser): array|false
    {
        $sql = "SELECT u.id_user, u.nom, u.prenom,
                       u.id_role, c.id_company,
                       c.nom_entreprise
                FROM users u
                LEFT JOIN companies c ON c.id_user = u.id_user
                WHERE u.id_user = :id
                AND u.statut = 'Actif'
                AND u.id_role IN (2, 3)";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $idUser]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create(array $publisher, array $data): void
    {
        $role = (int) $publisher['id_role'];

        $sql = "INSERT INTO internship_offers (
                    id_author,
                    id_company,
                    titre,
                    description,
                    type_offre,
                    domaine,
                    lieu,
                    mode_travail,
                    nombre_postes,
                    date_limite,
                    statut,
                    source_type
                ) VALUES (
                    :author,
                    :company,
                    :titre,
                    :description,
                    :type,
                    :domaine,
                    :lieu,
                    :mode,
                    :postes,
                    :date_limite,
                    'En attente',
                    :source
                )";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            'author' => $publisher['id_user'],
            'company' => $role === 2
                ? $publisher['id_company'] : null,
            'titre' => $data['titre'],
            'description' => $data['description'],
            'type' => $data['type_offre'],
            'domaine' => $data['domaine'],
            'lieu' => $data['lieu'],
            'mode' => $data['mode_travail'],
            'postes' => $data['nombre_postes'],
            'date_limite' => $data['date_limite'] ?: null,
            'source' => $role === 2
                ? 'Entreprise' : 'Laureat'
        ]);
    }

    public function getOwnedOffer(int $id, int $author): array|false
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM internship_offers
             WHERE id_offer = :id AND id_author = :author"
        );

        $stmt->execute([
            'id' => $id,
            'author' => $author
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function updateOffer(
        int $id,
        int $author,
        array $data
    ): bool {
        $sql = "UPDATE internship_offers SET
                    titre = :titre,
                    description = :description,
                    type_offre = :type_offre,
                    domaine = :domaine,
                    lieu = :lieu,
                    mode_travail = :mode_travail,
                    nombre_postes = :nombre_postes,
                    date_limite = :date_limite,
                    statut = 'En attente',
                    date_modification = CURRENT_TIMESTAMP
                WHERE id_offer = :id
                AND id_author = :author
                AND places_occupees <= :capacity";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            'titre' => $data['titre'],
            'description' => $data['description'],
            'type_offre' => $data['type_offre'],
            'domaine' => $data['domaine'],
            'lieu' => $data['lieu'],
            'mode_travail' => $data['mode_travail'],
            'nombre_postes' => $data['nombre_postes'],
            'date_limite' => $data['date_limite'] ?: null,
            'id' => $id,
            'author' => $author,
            'capacity' => $data['nombre_postes']
        ]);

        return $stmt->rowCount() === 1;
    }

    public function deleteOffer(int $id, int $author): bool
    {
        $sql = "DELETE FROM internship_offers o
                WHERE o.id_offer = :id
                AND o.id_author = :author
                AND NOT EXISTS (
                    SELECT 1 FROM applications a
                    WHERE a.id_offer = o.id_offer
                )";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            'id' => $id,
            'author' => $author
        ]);

        return $stmt->rowCount() === 1;
    }

    public function getMyOffers(int $idUser): array
    {
        $sql = "SELECT *
                FROM internship_offers
                WHERE id_author = :id
                ORDER BY date_publication DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $idUser]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}