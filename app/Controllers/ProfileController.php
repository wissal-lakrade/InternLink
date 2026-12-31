<?php

require_once __DIR__ . '/../Models/User.php';
require_once __DIR__ . '/../Models/Profile.php';

class ProfileController
{
    private function getConnectedUser(): array
    {
        if (empty($_SESSION['id_user'])) {
            header('Location: index.php?page=connexion');
            exit;
        }

        $userModel = new User();

        $user = $userModel->findById(
            (int) $_SESSION['id_user']
        );

        if (!$user || $user['statut'] !== 'Actif') {
            $_SESSION = [];
            header('Location: index.php?page=connexion');
            exit;
        }

        return $user;
    }

    private function getSpecificProfile(array $user): array
    {
        $profileModel = new Profile();
        $idUser = (int) $user['id_user'];
        $idRole = (int) $user['id_role'];

        return match ($idRole) {
            1 => $profileModel->getStudent($idUser) ?? [],
            2 => $profileModel->getCompany($idUser) ?? [],
            3 => $profileModel->getAlumni($idUser) ?? [],
            default => []
        };
    }

    public function index(): void
    {
        $user = $this->getConnectedUser();
        $profile = $this->getSpecificProfile($user);

        require __DIR__ . '/../Views/profile/index.php';
    }

    public function edit(): void
    {
        $user = $this->getConnectedUser();
        $profile = $this->getSpecificProfile($user);

        if (empty($_SESSION['csrf_profile'])) {
            $_SESSION['csrf_profile'] = bin2hex(random_bytes(32));
        }

        require __DIR__ . '/../Views/profile/edit.php';
    }

    public function update(): void
    {
        $user = $this->getConnectedUser();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=profil');
            exit;
        }

        if (
            empty($_SESSION['csrf_profile']) ||
            !is_string($_POST['csrf_token'] ?? null) ||
            !hash_equals(
                $_SESSION['csrf_profile'],
                $_POST['csrf_token']
            )
        ) {
            http_response_code(403);
            exit('Requête non autorisée.');
        }

        $idUser = (int) $user['id_user'];
        $idRole = (int) $user['id_role'];

        $nom = trim($_POST['nom'] ?? '');
        $prenom = trim($_POST['prenom'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $telephone = trim($_POST['telephone'] ?? '');

        $userModel = new User();
        $profileModel = new Profile();
        $pdo = Database::getConnection();

        try {
            if (
                $nom === '' ||
                $prenom === '' ||
                !filter_var($email, FILTER_VALIDATE_EMAIL) ||
                strlen($nom) > 100 ||
                strlen($prenom) > 100 ||
                strlen($email) > 150 ||
                strlen($telephone) > 20
            ) {
                throw new InvalidArgumentException(
                    "Veuillez vérifier vos informations."
                );
            }

            if (
                $userModel->emailExistsForOtherUser(
                    $email,
                    $idUser
                )
            ) {
                throw new InvalidArgumentException(
                    "Cette adresse email est déjà utilisée."
                );
            }

            if (
                in_array($idRole, [1, 2, 3], true) &&
                !$this->getSpecificProfile($user)
            ) {
                throw new InvalidArgumentException(
                    "Votre profil spécifique est introuvable."
                );
            }

            $pdo->beginTransaction();

            $userModel->updateProfile(
                $idUser,
                $nom,
                $prenom,
                $email,
                $telephone !== '' ? $telephone : null
            );

            if ($idRole === 1) {
                $profileModel->updateStudent($idUser, [
                    'filiere' => trim($_POST['filiere'] ?? ''),
                    'niveau_etude' => trim($_POST['niveau_etude'] ?? ''),
                    'universite' => trim($_POST['universite'] ?? ''),
                    'competences' => trim($_POST['competences'] ?? '')
                ]);
            }

            if ($idRole === 2) {
                $nomEntreprise = trim($_POST['nom_entreprise'] ?? '');

                if ($nomEntreprise === '') {
                    throw new InvalidArgumentException(
                        "Le nom de l'entreprise est obligatoire."
                    );
                }

                $profileModel->updateCompany($idUser, [
                    'nom_entreprise' => $nomEntreprise,
                    'secteur' => trim($_POST['secteur'] ?? ''),
                    'description' => trim($_POST['description'] ?? ''),
                    'adresse' => trim($_POST['adresse'] ?? ''),
                    'site_web' => trim($_POST['site_web'] ?? '')
                ]);
            }

            if ($idRole === 3) {
                $annee = trim($_POST['annee_diplomation'] ?? '');

                if (
                    $annee !== '' &&
                    (
                        !ctype_digit($annee) ||
                        (int) $annee < 1900 ||
                        (int) $annee > (int) date('Y') + 10
                    )
                ) {
                    throw new InvalidArgumentException(
                        "Année de diplomation invalide."
                    );
                }

                $profileModel->updateAlumni($idUser, [
                    'universite' => trim($_POST['universite'] ?? ''),
                    'diplome' => trim($_POST['diplome'] ?? ''),
                    'annee_diplomation' => $annee !== ''
                        ? (int) $annee : null,
                    'poste_actuel' => trim($_POST['poste_actuel'] ?? ''),
                    'entreprise_actuelle' => trim($_POST['entreprise_actuelle'] ?? ''),
                    'experience' => trim($_POST['experience'] ?? ''),
                    'competences' => trim($_POST['competences'] ?? ''),
                    'linkedin' => trim($_POST['linkedin'] ?? '')
                ]);
            }

            $pdo->commit();

            $_SESSION['nom'] = $nom;
            $_SESSION['prenom'] = $prenom;
            $_SESSION['email'] = $email;

            unset($_SESSION['csrf_profile']);

            $_SESSION['succes'] =
                "Votre profil a été modifié avec succès.";

            header('Location: index.php?page=profil');
            exit;

        } catch (Throwable $e) {

            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            error_log($e->getMessage());

            $_SESSION['erreur'] =
                $e instanceof InvalidArgumentException
                ? $e->getMessage()
                : "Impossible de modifier votre profil.";

            header('Location: index.php?page=modifier-profil');
            exit;
        }
    }
}