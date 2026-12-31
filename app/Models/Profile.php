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
    public function getStudent(int $idUser): ?array
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM student_profiles WHERE id_user = :id_user"
        );

        $stmt->execute(['id_user' => $idUser]);

        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function getCompany(int $idUser): ?array
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM companies WHERE id_user = :id_user"
        );

        $stmt->execute(['id_user' => $idUser]);

        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function getAlumni(int $idUser): ?array
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM alumni_profiles WHERE id_user = :id_user"
        );

        $stmt->execute(['id_user' => $idUser]);

        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function updateStudent(int $idUser, array $data): void
    {
        $sql = "UPDATE student_profiles SET
                    filiere = :filiere,
                    niveau_etude = :niveau,
                    universite = :universite,
                    competences = :competences
                WHERE id_user = :id_user";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            'filiere' => $data['filiere'],
            'niveau' => $data['niveau_etude'],
            'universite' => $data['universite'],
            'competences' => $data['competences'],
            'id_user' => $idUser
        ]);
    }

    public function updateCompany(int $idUser, array $data): void
    {
        $sql = "UPDATE companies SET
                    nom_entreprise = :nom,
                    secteur = :secteur,
                    description = :description,
                    adresse = :adresse,
                    site_web = :site_web
                WHERE id_user = :id_user";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            'nom' => $data['nom_entreprise'],
            'secteur' => $data['secteur'],
            'description' => $data['description'],
            'adresse' => $data['adresse'],
            'site_web' => $data['site_web'],
            'id_user' => $idUser
        ]);
    }

    public function updateAlumni(int $idUser, array $data): void
    {
        $sql = "UPDATE alumni_profiles SET
                    universite = :universite,
                    diplome = :diplome,
                    annee_diplomation = :annee,
                    poste_actuel = :poste,
                    entreprise_actuelle = :entreprise,
                    experience = :experience,
                    competences = :competences,
                    linkedin = :linkedin
                WHERE id_user = :id_user";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            'universite' => $data['universite'],
            'diplome' => $data['diplome'],
            'annee' => $data['annee_diplomation'],
            'poste' => $data['poste_actuel'],
            'entreprise' => $data['entreprise_actuelle'],
            'experience' => $data['experience'],
            'competences' => $data['competences'],
            'linkedin' => $data['linkedin'],
            'id_user' => $idUser
        ]);
    }    
    public function updateCv(int $idUser, ?string $cv): void
{
    $stmt = $this->db->prepare(
        "UPDATE student_profiles
         SET cv = :cv
         WHERE id_user = :id_user"
    );

    $stmt->execute([
        'cv' => $cv,
        'id_user' => $idUser
    ]);

    if ($stmt->rowCount() !== 1) {
        throw new RuntimeException(
            'Profil étudiant introuvable.'
        );
    }
}
}
