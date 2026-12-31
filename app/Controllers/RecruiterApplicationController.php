<?php
require_once __DIR__ . '/../Models/RecruiterApplication.php';

class RecruiterApplicationController
{
    public function index(): void
    {
        if (empty($_SESSION['id_user'])) {
            header('Location: index.php?page=connexion');
            exit;
        }
        $owner = (int) $_SESSION['id_user'];
        $model = new RecruiterApplication();
        $company = $model->company($owner);
        if (!$company) {
            http_response_code(403);
            exit('Accès réservé aux entreprises.');
        }
        $companyId = (int)$company['id_company'];
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        if (isset($_GET['cv'])) {
            $offer = filter_var($_GET['offer'] ?? '', FILTER_VALIDATE_INT);
            $student = filter_var($_GET['student'] ?? '', FILTER_VALIDATE_INT);
            $name = $offer && $student
                ? $model->cv($owner, $companyId, $offer, $student) : null;
            if (!$name || !preg_match('/^[a-f0-9]{32}\.pdf$/D', $name)) {
                http_response_code(404);
                exit('CV introuvable.');
            }
            $path = __DIR__ . '/../../storage/cv/' . $name;
            if (!is_file($path)) {
                http_response_code(404);
                exit('CV introuvable.');
            }
            header('Content-Type: application/pdf');
            header('X-Content-Type-Options: nosniff');
            header('Cache-Control: private, no-store');
            header('Content-Disposition: attachment; filename="CV.pdf"');
            header('Content-Length: ' . filesize($path));
            readfile($path);
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $token = $_POST['csrf_token'] ?? '';
            if (!is_string($token) || !hash_equals($_SESSION['csrf_token'], $token)) {
                http_response_code(403);
                exit('Requête non valide.');
            }
            $offer = filter_var($_POST['offer'] ?? '', FILTER_VALIDATE_INT);
            $student = filter_var($_POST['student'] ?? '', FILTER_VALIDATE_INT);
            $status = $_POST['status'] ?? '';
            try {
                if (!$offer || !$student || !is_string($status)) {
                    throw new DomainException('Données incorrectes.');
                }
                $model->changeStatus($owner, $companyId, $offer, $student, $status);
                $_SESSION['recruitment_success'] = 'Statut de la candidature mis à jour.';
            } catch (DomainException $e) {
                $_SESSION['recruitment_error'] = $e->getMessage();
            } catch (Throwable $e) {
                error_log($e->getMessage());
                $_SESSION['recruitment_error'] = 'Impossible de traiter cette candidature.';
            }
            header('Location: index.php?page=candidatures-recues');
            exit;
        }

        $applications = $model->received($owner, $companyId);
        $filter = $_GET['statut'] ?? '';
        if (!is_string($filter)) {
            $filter = '';
        }
        $statuses = ['En attente', 'En cours d examen', 'Entretien', 'Acceptée', 'Refusée'];
        $counts = array_fill_keys($statuses, 0);
        foreach ($applications as $item) {
            if (isset($counts[$item['statut']])) {
                $counts[$item['statut']]++;
            }
        }
        $visible = in_array($filter, $statuses, true)
            ? array_values(array_filter($applications, fn($a) => $a['statut'] === $filter))
            : $applications;
        require __DIR__ . '/../Views/applications/candidatures-recues.php';
    }
}