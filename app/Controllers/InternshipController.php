<?php

require_once __DIR__ . '/../Middleware/AuthMiddleware.php';
require_once __DIR__ . '/../Models/Internship.php';
require_once __DIR__ . '/../Models/Application.php';

class InternshipController
{
    public function mesStages(): void
    {
        AuthMiddleware::requireRole([1]);

        $applicationModel = new Application();
        $internshipModel = new Internship();

        $idStudent = $applicationModel->getStudentId(
            (int) $_SESSION['id_user']
        );

        if ($idStudent === null) {
            http_response_code(403);
            exit('Profil étudiant introuvable.');
        }

        $stages = $internshipModel->getStudentInternships($idStudent);
        $rapports = $internshipModel->getStudentReports($idStudent);

        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        $csrfToken = $_SESSION['csrf_token'];

        $reportSuccess = $_SESSION['report_success'] ?? null;
        $reportError = $_SESSION['report_error'] ?? null;

        unset($_SESSION['report_success']);
        unset($_SESSION['report_error']);

        $rapportsParStage = [];

        foreach ($rapports as $rapport) {
            $rapportsParStage[$rapport['id_internship']][] = $rapport;
        }

        require __DIR__ . '/../Views/student/mes-stages.php';
    }


    public function deposerRapport(): void
    {
        AuthMiddleware::requireRole([1]);

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Methode non autorisee.');
        }

        $token = $_POST['csrf_token'] ?? '';

        if (
            !is_string($token) ||
            empty($_SESSION['csrf_token']) ||
            !hash_equals($_SESSION['csrf_token'], $token)
        ) {
            http_response_code(403);
            exit('Requete non autorisee.');
        }

        $applicationModel = new Application();
        $internshipModel = new Internship();

        $idStudent = $applicationModel->getStudentId(
            (int) $_SESSION['id_user']
        );

        $idInternship = filter_var(
            $_POST['id_internship'] ?? null,
            FILTER_VALIDATE_INT
        );

        $titre = is_string($_POST['titre'] ?? null)
            ? trim($_POST['titre'])
            : '';

        if (
            $idStudent === null ||
            !$idInternship ||
            !$internshipModel->belongsToStudent(
                $idInternship,
                $idStudent
            )
        ) {
            http_response_code(403);
            exit('Acces refuse.');
        }

        if ($titre === '' || mb_strlen($titre) > 200) {
            $_SESSION['report_error'] =
                'Veuillez saisir un titre valide (200 caracteres maximum).';

            header('Location: index.php?page=mes-stages');
            exit;
        }

        $file = $_FILES['rapport'] ?? null;

        if (
            !$file ||
            ($file['error'] ?? null) !== UPLOAD_ERR_OK ||
            !is_string($file['tmp_name'] ?? null) ||
            !is_uploaded_file($file['tmp_name'])
        ) {
            $_SESSION['report_error'] =
                'Veuillez selectionner un fichier PDF valide.';

            header('Location: index.php?page=mes-stages');
            exit;
        }

        $size = filesize($file['tmp_name']);

        if ($size === false || $size === 0 || $size > 5 * 1024 * 1024) {
            $_SESSION['report_error'] =
                'Le fichier ne doit pas depasser 5 Mo.';

            header('Location: index.php?page=mes-stages');
            exit;
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);

        if ($finfo->file($file['tmp_name']) !== 'application/pdf') {
            $_SESSION['report_error'] =
                'Seuls les fichiers PDF sont autorises.';

            header('Location: index.php?page=mes-stages');
            exit;
        }

        $directory = __DIR__ . '/../../storage/reports/';

        if (!is_dir($directory) &&
            !mkdir($directory, 0750, true) &&
            !is_dir($directory)) {

            $_SESSION['report_error'] =
                'Le dossier de stockage est indisponible.';

            header('Location: index.php?page=mes-stages');
            exit;
        }

        $filename = bin2hex(random_bytes(16)) . '.pdf';
        $destination = $directory . $filename;

        if (!move_uploaded_file($file['tmp_name'], $destination)) {
            $_SESSION['report_error'] =
                'Impossible de sauvegarder le fichier.';

            header('Location: index.php?page=mes-stages');
            exit;
        }

        try {
            $success = $internshipModel->createReport(
                $idInternship,
                $idStudent,
                $titre,
                $filename
            );

            if (!$success) {
                throw new RuntimeException(
                    'Enregistrement impossible.'
                );
            }

            $_SESSION['report_success'] =
                'Votre rapport a ete depose avec succes.';

        } catch (Throwable $e) {

            if (is_file($destination)) {
                unlink($destination);
            }

            error_log($e->getMessage());

            $_SESSION['report_error'] =
                'Une erreur est survenue lors du depot.';
        }

        header('Location: index.php?page=mes-stages');
        exit;
    }

}