<?php

require_once __DIR__ . '/../../config/Database.php';

class User
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function findByEmail(string $email): array|false
    {
        $sql = "SELECT * FROM users WHERE email = :email";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['email' => $email]);

        return $stmt->fetch();
    }

    public function create(
        string $nom,
        string $prenom,
        string $email,
        string $motDePasse,
        ?string $telephone,
        int $idRole
    ): int {
        $sql = "INSERT INTO users
                (nom, prenom, email, mot_de_passe, telephone, id_role, statut)
                VALUES
                (:nom, :prenom, :email, :mot_de_passe, :telephone, :id_role, 'Actif')
                RETURNING id_user";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            'nom' => $nom,
            'prenom' => $prenom,
            'email' => $email,
            'mot_de_passe' => password_hash($motDePasse, PASSWORD_DEFAULT),
            'telephone' => $telephone,
            'id_role' => $idRole
        ]);

        return (int) $stmt->fetchColumn();
        
    }
    
        public function verifyPassword(string $email, string $motDePasse): array|false
{
    $user = $this->findByEmail($email);

    if (!$user || !password_verify($motDePasse, $user['mot_de_passe'])) {
        return false;
    }

    if ($user['statut'] !== 'Actif') {
        return false;
    }

    return $user;
}
    public function findById(int $idUser): array|false
    {
        $sql = "SELECT id_user, nom, prenom, email,
                       telephone, id_role, statut, date_creation, photo_profil
                FROM users
                WHERE id_user = :id_user";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            'id_user' => $idUser
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function updateProfile(
        int $idUser,
        string $nom,
        string $prenom,
        string $email,
        ?string $telephone
    ): bool {
        $sql = "UPDATE users SET
                    nom = :nom,
                    prenom = :prenom,
                    email = :email,
                    telephone = :telephone
                WHERE id_user = :id_user";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'nom' => $nom,
            'prenom' => $prenom,
            'email' => $email,
            'telephone' => $telephone,
            'id_user' => $idUser
        ]);
    }

    public function emailExistsForOtherUser(
        string $email,
        int $idUser
    ): bool {
        $sql = "SELECT COUNT(*)
                FROM users
                WHERE email = :email
                AND id_user <> :id_user";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            'email' => $email,
            'id_user' => $idUser
        ]);

        return (int) $stmt->fetchColumn() > 0;
    }
    public function updatePhoto(int $idUser, ?string $photo): void
{
    $stmt = $this->db->prepare(
        "UPDATE users
         SET photo_profil = :photo
         WHERE id_user = :id_user"
    );

    $stmt->execute([
        'photo' => $photo,
        'id_user' => $idUser
    ]);
}
}
