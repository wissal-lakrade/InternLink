<?php

require_once __DIR__ . '/../Models/User.php';
require_once __DIR__ . '/../Models/Profile.php';

class AuthController
{
    public function register(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }

        $nom = trim($_POST['nom'] ?? '');
        $prenom = trim($_POST['prenom'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $motDePasse = $_POST['mot_de_passe'] ?? '';
        $confirmation = $_POST['confirmation'] ?? '';
        $telephone = trim($_POST['telephone'] ?? '');
        $idRole = (int) ($_POST['id_role'] ?? 0);

        if (
            $nom === '' ||
            $prenom === '' ||
            !filter_var($email, FILTER_VALIDATE_EMAIL) ||
            $motDePasse === '' ||
            $motDePasse !== $confirmation ||
            !in_array($idRole, [1, 2, 3], true)
        ) {
            $_SESSION['erreur'] = "Veuillez vérifier les informations saisies.";
            header('Location: index.php?page=inscription');
            exit;
        }

        $userModel = new User();
        $profileModel = new Profile();
        $pdo = Database::getConnection();

        try {
            if ($userModel->findByEmail($email)) {
                $_SESSION['erreur'] = "Cette adresse email est déjà utilisée.";
                header('Location: index.php?page=inscription');
                exit;
            }

            $pdo->beginTransaction();

            $idUser = $userModel->create(
                $nom,
                $prenom,
                $email,
                $motDePasse,
                $telephone !== '' ? $telephone : null,
                $idRole
            );

            if ($idRole === 1) {
                $profileModel->createStudent(
                    $idUser,
                    trim($_POST['filiere'] ?? '') ?: null,
                    trim($_POST['niveau_etude'] ?? '') ?: null,
                    trim($_POST['universite_etudiant'] ?? '') ?: null
                );
            } elseif ($idRole === 2) {
                $nomEntreprise = trim($_POST['nom_entreprise'] ?? '');

                if ($nomEntreprise === '') {
                    throw new Exception("Le nom de l'entreprise est obligatoire.");
                }

                $profileModel->createCompany(
                    $idUser,
                    $nomEntreprise,
                    trim($_POST['secteur'] ?? '') ?: null,
                    trim($_POST['description'] ?? '') ?: null,
                    trim($_POST['adresse'] ?? '') ?: null,
                    trim($_POST['site_web'] ?? '') ?: null
                );
            } elseif ($idRole === 3) {
                $annee = trim($_POST['annee_diplomation'] ?? '');

                $profileModel->createAlumni(
                    $idUser,
                    trim($_POST['universite_laureat'] ?? '') ?: null,
                    trim($_POST['diplome'] ?? '') ?: null,
                    $annee !== '' ? (int) $annee : null,
                    trim($_POST['poste_actuel'] ?? '') ?: null,
                    trim($_POST['entreprise_actuelle'] ?? '') ?: null
                );
            }

            $pdo->commit();

            $_SESSION['succes'] = "Votre compte a été créé avec succès.";
            header('Location: index.php?page=connexion');
            exit;

        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            $_SESSION['erreur'] = "Une erreur est survenue lors de l'inscription.";
            error_log($e->getMessage());

            header('Location: index.php?page=inscription');
            exit;
        }
        
    }
    public function login(): void
    {
    

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        return;
    }

    $email = trim($_POST['email'] ?? '');
    $motDePasse = $_POST['mot_de_passe'] ?? '';

    if ($email === '' || $motDePasse === '') {
        $_SESSION['erreur'] = "Veuillez remplir tous les champs.";
        header('Location: index.php?page=connexion');
        exit;
    }

    $userModel = new User();

    try {
        $user = $userModel->verifyPassword($email, $motDePasse);

        if (!$user) {
            $_SESSION['erreur'] = "Email ou mot de passe incorrect.";
            header('Location: index.php?page=connexion');
            exit;
        }

        session_regenerate_id(true);

        $_SESSION['id_user'] = $user['id_user'];
        $_SESSION['nom'] = $user['nom'];
        $_SESSION['prenom'] = $user['prenom'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['id_role'] = $user['id_role'];

        // Redirection selon le role
if ((int) $_SESSION['id_role'] === 1) {
    header('Location: index.php?page=espace-etudiant');
} else {
    header('Location: index.php');
}

exit;

    } catch (Throwable $e) {
        error_log($e->getMessage());

        $_SESSION['erreur'] = "Une erreur est survenue. Veuillez réessayer.";
        header('Location: index.php?page=connexion');
        exit;
    }
}
public function logout(): void
{
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();

        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }

    session_destroy();

    header('Location: index.php?page=connexion');
    exit;
}
}