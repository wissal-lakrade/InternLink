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

    if (isset($_GET['photo'])) $this->servePhoto($user);
    $profile = $this->getSpecificProfile($user);

    if (empty($_SESSION['csrf_cv'])) {
        $_SESSION['csrf_cv'] = bin2hex(random_bytes(32));
    }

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

        if (isset($_POST['photo_action'])) $this->changePhoto($user);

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

    // ==========================================
    // GESTION DU CURRICULUM VITAE
    // ==========================================

    private function cvDirectory(): string
    {
        // Stockage privé en dehors de htdocs
        return dirname(__DIR__, 4)
            . '/internlink_private/cv/';
    }

    private function getCvStudent(): array
    {
        $user = $this->getConnectedUser();

        if ((int) $user['id_role'] !== 1) {
            http_response_code(403);
            exit('Accès réservé aux étudiants.');
        }

        return $user;
    }

    private function verifyCvRequest(): void
    {
        if (
            $_SERVER['REQUEST_METHOD'] !== 'POST' ||
            empty($_SESSION['csrf_cv']) ||
            !is_string($_POST['csrf_token'] ?? null) ||
            !hash_equals(
                $_SESSION['csrf_cv'],
                $_POST['csrf_token']
            )
        ) {
            http_response_code(403);
            exit('Requête non autorisée.');
        }
    }

    private function cvPath(?string $filename): ?string
    {
        if (
            !$filename ||
            !preg_match('/^[a-f0-9]{32}\.pdf$/D', $filename)
        ) {
            return null;
        }

        return $this->cvDirectory() . $filename;
    }

    public function uploadCv(): void
    {
        $user = $this->getCvStudent();
        $this->verifyCvRequest();

        $idUser = (int) $user['id_user'];
        $model = new Profile();
        $newPath = null;

        try {

            $student = $model->getStudent($idUser);

            if (!$student) {
                throw new RuntimeException(
                    'Profil étudiant introuvable.'
                );
            }

            $file = $_FILES['cv'] ?? null;

            if (
                !$file ||
                $file['error'] !== UPLOAD_ERR_OK
            ) {
                throw new InvalidArgumentException(
                    'Veuillez sélectionner un fichier PDF valide.'
                );
            }

            if (
                $file['size'] <= 0 ||
                $file['size'] > 5 * 1024 * 1024
            ) {
                throw new InvalidArgumentException(
                    'Le CV ne doit pas dépasser 5 Mo.'
                );
            }

            $finfo = new finfo(FILEINFO_MIME_TYPE);

            $mime = $finfo->file($file['tmp_name']);

            if (
                $mime !== 'application/pdf' ||
                strtolower(pathinfo(
                    $file['name'],
                    PATHINFO_EXTENSION
                )) !== 'pdf'
            ) {
                throw new InvalidArgumentException(
                    'Seuls les fichiers PDF sont autorisés.'
                );
            }

            $directory = $this->cvDirectory();

            if (
                !is_dir($directory) &&
                !mkdir($directory, 0700, true) &&
                !is_dir($directory)
            ) {
                throw new RuntimeException(
                    'Impossible de créer le dossier.'
                );
            }

            $filename = bin2hex(random_bytes(16)) . '.pdf';

            $newPath = $directory . $filename;

            if (!move_uploaded_file(
                $file['tmp_name'],
                $newPath
            )) {
                throw new RuntimeException(
                    'Impossible de stocker le document.'
                );
            }

            $model->updateCv($idUser, $filename);

            $newPath = null;

            // Supprimer l'ancien CV après la mise à jour
            $oldPath = $this->cvPath(
                $student['cv'] ?? null
            );

            if ($oldPath && is_file($oldPath)) {
                @unlink($oldPath);
            }

            $_SESSION['succes'] =
                'Votre CV a été enregistré avec succès.';

        } catch (Throwable $e) {

            if ($newPath && is_file($newPath)) {
                @unlink($newPath);
            }

            error_log($e->getMessage());

            $_SESSION['erreur'] =
                $e instanceof InvalidArgumentException
                    ? $e->getMessage()
                    : 'Impossible d’enregistrer votre CV.';
        }

        header('Location: index.php?page=profil');
        exit;
    }

    public function viewCv(bool $download = false): void
    {
        $user = $this->getCvStudent();

        $model = new Profile();

        $student = $model->getStudent(
            (int) $user['id_user']
        );

        $path = $this->cvPath(
            $student['cv'] ?? null
        );

        if (!$path || !is_file($path)) {
            http_response_code(404);
            exit('CV introuvable.');
        }

        $filename = 'CV_' . (int) $user['id_user'] . '.pdf';

        header('Content-Type: application/pdf');

        header('X-Content-Type-Options: nosniff');

        header('Cache-Control: private, no-store');

        header('Content-Length: ' . filesize($path));

        header(
            'Content-Disposition: ' .
            ($download ? 'attachment' : 'inline') .
            '; filename="' . $filename . '"'
        );

        readfile($path);
        exit;
    }

    public function deleteCv(): void
    {
        $user = $this->getCvStudent();
        $this->verifyCvRequest();

        $idUser = (int) $user['id_user'];

        $model = new Profile();

        try {

            $student = $model->getStudent($idUser);

            $path = $this->cvPath(
                $student['cv'] ?? null
            );

            $model->updateCv($idUser, null);

            if ($path && is_file($path)) {
                @unlink($path);
            }

            $_SESSION['succes'] =
                'Votre CV a été supprimé.';

        } catch (Throwable $e) {

            error_log($e->getMessage());

            $_SESSION['erreur'] =
                'Impossible de supprimer votre CV.';
        }

        header('Location: index.php?page=profil');
        exit;
    }


    private function photoPath(?string $name): ?string
    {
        if (!$name || !preg_match('/^[a-f0-9]{32}\.(jpg|png|webp)$/D', $name)) return null;
        return dirname(__DIR__, 4) . '/internlink_private/photos/' . $name;
    }

    private function servePhoto(array $user): void
{
    $path = $this->photoPath($user['photo_profil'] ?? null);

    if (!$path || !is_file($path)) {
        http_response_code(404);
        exit;
    }

    while (ob_get_level() > 0) {
        ob_end_clean();
    }

    header('Content-Type: ' . mime_content_type($path));
    header('Content-Length: ' . filesize($path));
    header('X-Content-Type-Options: nosniff');
    header('Cache-Control: private, no-store');

    readfile($path);
    exit;
}

    private function changePhoto(array $user): void
    {
        $new = null;
        try {
            $model = new User();
            $old = $this->photoPath($user['photo_profil'] ?? null);
            $name = null;
            if (($_POST['photo_action'] ?? '') !== 'delete') {
                $f = $_FILES['photo'] ?? null;
                if (!$f || $f['error'] !== UPLOAD_ERR_OK || $f['size'] <= 0 || $f['size'] > 2*1024*1024) {
                    throw new InvalidArgumentException('Choisissez une image de 2 Mo maximum.');
                }
                $types = ['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];
                $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
                $info = @getimagesize($f['tmp_name']);
                if (!isset($types[$mime]) || !$info || $info['mime'] !== $mime || $info[0] > 6000 || $info[1] > 6000) {
                    throw new InvalidArgumentException('Image JPG, PNG ou WebP valide requise (6000 pixels maximum par côté).');
                }
                $name = bin2hex(random_bytes(16)) . '.' . $types[$mime];
                $new = $this->photoPath($name);
                $dir = dirname($new);
                if (!is_dir($dir) && !mkdir($dir, 0700, true) && !is_dir($dir)) throw new RuntimeException('Dossier inaccessible.');
                if (!move_uploaded_file($f['tmp_name'], $new)) throw new RuntimeException('Stockage impossible.');
            }
            $model->updatePhoto((int)$user['id_user'], $name);
            $new = null;
            if ($old && is_file($old)) @unlink($old);
            $_SESSION['succes'] = $name ? 'Photo de profil enregistrée.' : 'Photo de profil supprimée.';
        } catch (Throwable $e) {
            if ($new && is_file($new)) @unlink($new);
            error_log($e->getMessage());
            $_SESSION['erreur'] = $e instanceof InvalidArgumentException ? $e->getMessage() : 'Impossible de modifier la photo.';
        }
        header('Location: index.php?page=modifier-profil');
        exit;
    }
}
