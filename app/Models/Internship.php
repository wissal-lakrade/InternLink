<?php

require_once __DIR__ . '/../../config/Database.php';

class Internship
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function getStudentInternships(int $idStudent): array
    {
        $sql = "SELECT
                    i.*,
                    o.titre,
                    o.domaine,
                    o.lieu,
                    o.mode_travail,
                    c.nom_entreprise,
                    u.nom AS coordinateur_nom,
                    u.prenom AS coordinateur_prenom
                FROM internships i
                INNER JOIN applications a
                    ON i.id_application = a.id_application
                INNER JOIN internship_offers o
                    ON a.id_offer = o.id_offer
                LEFT JOIN companies c
                    ON o.id_company = c.id_company
                LEFT JOIN users u
                    ON i.id_coordinator = u.id_user
                WHERE a.id_student = :id_student
                ORDER BY i.date_debut DESC";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            'id_student' => $idStudent
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getStudentReports(int $idStudent): array
{
    $sql = "SELECT r.*
            FROM internship_reports r
            INNER JOIN internships i
                ON r.id_internship = i.id_internship
            INNER JOIN applications a
                ON i.id_application = a.id_application
            WHERE a.id_student = :id_student
            ORDER BY r.date_depot DESC";

    $stmt = $this->db->prepare($sql);

    $stmt->execute([
        'id_student' => $idStudent
    ]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}



    public function belongsToStudent(
        int $idInternship,
        int $idStudent
    ): bool {
        $sql = "SELECT 1
                FROM internships i
                INNER JOIN applications a
                    ON i.id_application = a.id_application
                WHERE i.id_internship = :id_internship
                AND a.id_student = :id_student";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            'id_internship' => $idInternship,
            'id_student' => $idStudent
        ]);

        return (bool) $stmt->fetchColumn();
    }

    public function createReport(
        int $idInternship,
        int $idStudent,
        string $titre,
        string $fichier
    ): bool {
        $sql = "INSERT INTO internship_reports
                    (id_internship, titre, fichier_rapport, statut)
                SELECT i.id_internship, :titre, :fichier, 'En attente'
                FROM internships i
                INNER JOIN applications a
                    ON i.id_application = a.id_application
                WHERE i.id_internship = :id_internship
                AND a.id_student = :id_student";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            'id_internship' => $idInternship,
            'id_student' => $idStudent,
            'titre' => $titre,
            'fichier' => $fichier
        ]);

        return $stmt->rowCount() === 1;
    }

}