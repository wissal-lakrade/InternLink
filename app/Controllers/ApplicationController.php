<?php

require_once __DIR__ . '/../Models/Application.php';
require_once __DIR__ . '/../Middleware/AuthMiddleware.php';

class ApplicationController
{
    public function postuler(): void
    {
        AuthMiddleware::requireRole([1]);

        $model = new Application();

        $idUser = (int) $_SESSION['id_user'];
        $idStudent = $model->getStudentId($idUser);

        if ($idStudent === null) {
            http_response_code(403);
            exit('Profil étudiant introuvable.');
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Méthode non autorisée.');
        }

        $token = $_POST['csrf_token'] ?? '';

        if (
            !is_string($token) ||
            empty($_SESSION['csrf_token']) ||
            !hash_equals($_SESSION['csrf_token'], $token)
        ) {
            http_response_code(403);
            exit('Requête non autorisée.');
        }

        $idOffer = filter_input(
            INPUT_POST,
            'id_offer',
            FILTER_VALIDATE_INT
        );

        $lettre = $_POST['lettre_motivation'] ?? '';
        $lettre = is_string($lettre) ? trim($lettre) : '';

        if (!$idOffer || $idOffer <= 0 || $lettre === '') {
            $_SESSION['application_error'] =
                'Veuillez compléter les informations demandées.';

            header('Location: index.php?page=offres');
            exit;
        }

        if ($model->hasApplied($idOffer, $idStudent)) {
            $_SESSION['application_error'] =
                'Vous avez déjà postulé à cette offre.';

            header('Location: index.php?page=offres');
            exit;
        }

        // Validation du CV
$cv = $_FILES['cv'] ?? null;

if (
    !$cv ||
    $cv['error'] !== UPLOAD_ERR_OK ||
    !is_uploaded_file($cv['tmp_name'])
) {
    $_SESSION['application_error'] =
        'Veuillez joindre un CV valide.';

    header('Location: index.php?page=offres');
    exit;
}

// Taille maximale : 5 Mo
if ($cv['size'] > 5 * 1024 * 1024) {
    $_SESSION['application_error'] =
        'Le CV ne doit pas dépasser 5 Mo.';

    header('Location: index.php?page=offres');
    exit;
}

// Verification du type de fichier
$finfo = new finfo(FILEINFO_MIME_TYPE);
$mime = $finfo->file($cv['tmp_name']);

if ($mime !== 'application/pdf') {
    $_SESSION['application_error'] =
        'Seuls les fichiers PDF sont autorisés.';

    header('Location: index.php?page=offres');
    exit;
}

// Generation d'un nom unique
$nomCV = bin2hex(random_bytes(16)) . '.pdf';

$dossier = __DIR__ . '/../../storage/cv/';

if (!is_dir($dossier)) {
    mkdir($dossier, 0755, true);
}

$destination = $dossier . $nomCV;

// Enregistrement du fichier
if (!move_uploaded_file($cv['tmp_name'], $destination)) {
    $_SESSION['application_error'] =
        'Impossible d’enregistrer le CV.';

    header('Location: index.php?page=offres');
    exit;
}

// Enregistrement de la candidature
try {
    $success = $model->create(
        $idOffer,
        $idStudent,
        $lettre,
        $nomCV
    );
} catch (Throwable $e) {
    unlink($destination);
    error_log($e->getMessage());

    $_SESSION['application_error'] =
        'Une erreur est survenue lors de la candidature.';

    header('Location: index.php?page=offres');
    exit;
}

// Suppression du CV si la candidature echoue
if (!$success && is_file($destination)) {
    unlink($destination);
}

        if ($success) {
            $_SESSION['application_success'] =
                'Votre candidature a été envoyée avec succès.';
        } else {
            $_SESSION['application_error'] =
                'Cette offre est indisponible ou vous avez déjà postulé.';
        }

        header('Location: index.php?page=offres');
        exit;
    }
    public function mesCandidatures(): void
{
    AuthMiddleware::requireRole([1]);

    $model = new Application();

    $idStudent = $model->getStudentId(
        (int) $_SESSION['id_user']
    );

    if ($idStudent === null) {
        http_response_code(403);
        exit('Profil étudiant introuvable.');
    }

    $candidatures = $model->getStudentApplications($idStudent);

    $stats = [
        'total' => count($candidatures),
        'en_attente' => 0,
        'en_examen' => 0,
        'entretien' => 0,
        'acceptees' => 0,
        'refusees' => 0
    ];

    foreach ($candidatures as $candidature) {

        switch ($candidature['statut']) {

            case 'En attente':
                $stats['en_attente']++;
                break;

            case 'En cours d examen':
                $stats['en_examen']++;
                break;

            case 'Entretien':
                $stats['entretien']++;
                break;

            case 'Acceptée':
                $stats['acceptees']++;
                break;

            case 'Refusée':
                $stats['refusees']++;
                break;
        }
    }

    require __DIR__ . '/../Views/applications/mes-candidatures.php';
}
}