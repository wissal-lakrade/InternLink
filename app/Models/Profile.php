<?php

require_once __DIR__ . '/../../config/Database.php';

class Profile
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function createStudent(
        int $idUser,
        ?string $filiere,
        ?string $niveau,
        ?string $universite
    ): void {
        $sql = "INSERT INTO student_profiles
                (id_user, filiere, niveau_etude, universite)
                VALUES (:id_user, :filiere, :niveau, :universite)";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'id_user' => $idUser,
            'filiere' => $filiere,
            'niveau' => $niveau,
            'universite' => $universite
        ]);
    }

    public function createCompany(
        int $idUser,
        string $nomEntreprise,
        ?string $secteur,
        ?string $description,
        ?string $adresse,
        ?string $siteWeb
    ): void {
        $sql = "INSERT INTO companies
                (id_user, nom_entreprise, secteur, description, adresse, site_web)
                VALUES
                (:id_user, :nom, :secteur, :description, :adresse, :site_web)";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'id_user' => $idUser,
            'nom' => $nomEntreprise,
            'secteur' => $secteur,
            'description' => $description,
            'adresse' => $adresse,
            'site_web' => $siteWeb
        ]);
    }

    public function createAlumni(
        int $idUser,
        ?string $universite,
        ?string $diplome,
        ?int $anneeDiplomation,
        ?string $posteActuel,
        ?string $entrepriseActuelle
    ): void {
        $sql = "INSERT INTO alumni_profiles
                (id_user, universite, diplome, annee_diplomation,
                 poste_actuel, entreprise_actuelle)
                VALUES
                (:id_user, :universite, :diplome, :annee,
                 :poste, :entreprise)";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'id_user' => $idUser,
            'universite' => $universite,
            'diplome' => $diplome,
            'annee' => $anneeDiplomation,
            'poste' => $posteActuel,
            'entreprise' => $entrepriseActuelle
        ]);
    }
}
