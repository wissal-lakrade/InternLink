<?php
require_once __DIR__ . '/../Models/CoordinatorOffer.php';

class CoordinatorController
{
    public function index(): void
    {
        if (empty($_SESSION['id_user'])) {
            header('Location: index.php?page=connexion');
            exit;
        }
        $model = new CoordinatorOffer();
        $coordinator = $model->coordinator((int)$_SESSION['id_user']);
        if (!$coordinator) {
            http_response_code(403);
            exit('Accès réservé aux coordinateurs.');
        }
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $token = $_POST['csrf_token'] ?? '';
            if (!is_string($token) || !hash_equals($_SESSION['csrf_token'], $token)) {
                http_response_code(403);
                exit('Requête non autorisée.');
            }
            $offer = filter_var($_POST['id_offer'] ?? '', FILTER_VALIDATE_INT);
            $decision = $_POST['decision'] ?? '';
            try {
                if (!$offer || !is_string($decision) || !$model->decide($offer,$decision)) {
                    $_SESSION['coord_error'] = 'L’offre est introuvable ou a déjà été traitée.';
                } else {
                    $_SESSION['coord_success'] = $decision === 'approve'
                        ? 'Offre validée et accessible aux étudiants.'
                        : 'Offre refusée.';
                }
            } catch (Throwable $e) {
                error_log($e->getMessage());
                $_SESSION['coord_error'] = 'Impossible de traiter cette offre.';
            }
            header('Location: index.php?page=coordinateur');
            exit;
        }

        $offers = $model->allOffers();
        $pending = count(array_filter($offers, fn($o) => $o['statut']==='En attente'));
        $active = count(array_filter($offers, fn($o) => $o['statut']==='Active'));
        $rejected = count(array_filter($offers, fn($o) => preg_match('/^(refus|rejet)/i',$o['statut'])));
        $totalApplications = array_sum(array_column($offers,'total_candidatures'));
        $filter = $_GET['filtre'] ?? 'attente';
        if (!is_string($filter)) { $filter = 'attente'; }
        $visible = array_values(array_filter($offers, function ($o) use ($filter) {
            return match($filter) {
                'attente' => $o['statut']==='En attente',
                'actives' => $o['statut']==='Active',
                'refusees' => (bool)preg_match('/^(refus|rejet)/i',$o['statut']),
                default => true
            };
        }));
        require __DIR__ . '/../Views/coordinator/index.php';
    }
}