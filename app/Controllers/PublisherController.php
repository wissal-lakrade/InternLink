<?php

require_once __DIR__ . '/../Models/PublisherOffer.php';

class PublisherController
{
    public function index(string $page): void
    {
        if (empty($_SESSION['id_user'])) {
            header('Location: index.php?page=connexion');
            exit;
        }

        $model = new PublisherOffer();

        $publisher = $model->getPublisher(
            (int) $_SESSION['id_user']
        );

        if (
            !$publisher ||
            (
                (int) $publisher['id_role'] === 2 &&
                empty($publisher['id_company'])
            )
        ) {
            http_response_code(403);
            exit('Accès non autorisé.');
        }

        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] =
                bin2hex(random_bytes(32));
        }

        $errors = [];
        $data = [];
        $editing = false;
        $author = (int) $publisher['id_user'];

        if ($page === 'publier-offre' && isset($_GET['edit'])) {
            $editId = filter_var(
                $_GET['edit'],
                FILTER_VALIDATE_INT,
                ['options' => ['min_range' => 1]]
            );

            $editing = $editId
                ? $model->getOwnedOffer($editId, $author)
                : false;

            if (!$editing) {
                http_response_code(404);
                exit('Offre introuvable.');
            }

            $data = $editing;
        }

        if (
            $page === 'mes-offres' &&
            $_SERVER['REQUEST_METHOD'] === 'POST'
        ) {
            $token = $_POST['csrf_token'] ?? '';

            if (!is_string($token) ||
                !hash_equals($_SESSION['csrf_token'], $token)
            ) {
                http_response_code(403);
                exit('Requete non valide.');
            }

            $id = filter_var(
                $_POST['id_offer'] ?? '',
                FILTER_VALIDATE_INT,
                ['options' => ['min_range' => 1]]
            );

            try {
                if (
                    $id &&
                    ($_POST['action'] ?? '') === 'delete' &&
                    $model->deleteOffer($id, $author)
                ) {
                    $_SESSION['offer_success'] =
                        'Offre supprimee avec succes.';
                } else {
                    $_SESSION['offer_error'] =
                        'Suppression impossible : offre introuvable ou candidatures existantes.';
                }
            } catch (Throwable $e) {
                error_log($e->getMessage());
                $_SESSION['offer_error'] =
                    'Impossible de supprimer cette offre.';
            }

            header('Location: index.php?page=mes-offres');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST'
            && $page === 'publier-offre') {

            $token = $_POST['csrf_token'] ?? '';

            if (!is_string($token) ||
                !hash_equals($_SESSION['csrf_token'], $token)
            ) {
                http_response_code(403);
                exit('Requête non valide.');
            }

            $fields = [
                'titre',
                'description',
                'type_offre',
                'domaine',
                'lieu',
                'mode_travail',
                'nombre_postes',
                'date_limite'
            ];

            foreach ($fields as $field) {
                $value = $_POST[$field] ?? '';
                $data[$field] = is_string($value)
                    ? trim($value) : '';
            }

            if (
                $data['titre'] === '' ||
                $data['description'] === '' ||
                $data['domaine'] === '' ||
                $data['lieu'] === ''
            ) {
                $errors[] =
                    'Veuillez remplir les champs obligatoires.';
            }

            if (
                mb_strlen($data['titre']) > 200 ||
                mb_strlen($data['domaine']) > 100 ||
                mb_strlen($data['lieu']) > 150
            ) {
                $errors[] = 'Un champ est trop long.';
            }

            if (!in_array(
                $data['type_offre'],
                ['Stage', 'Emploi'],
                true
            )) {
                $errors[] = "Type d'offre invalide.";
            }

            if (!in_array(
                $data['mode_travail'],
                ['Présentiel', 'À distance', 'Hybride'],
                true
            )) {
                $errors[] = 'Mode de travail invalide.';
            }

            $places = filter_var(
                $data['nombre_postes'],
                FILTER_VALIDATE_INT,
                ['options' => [
                    'min_range' => 1,
                    'max_range' => 10000
                ]]
            );

            if ($places === false) {
                $errors[] = 'Nombre de postes invalide.';
            } else {
                $data['nombre_postes'] = $places;
            }

            if ($data['date_limite'] !== '') {
                $date = DateTimeImmutable::createFromFormat(
                    '!Y-m-d',
                    $data['date_limite']
                );

                if (
                    !$date ||
                    $date->format('Y-m-d') !==
                        $data['date_limite'] ||
                    $date < new DateTimeImmutable('today')
                ) {
                    $errors[] = 'Date limite invalide.';
                }
            }

            if (!$errors) {
                try {
                    if ($editing) {
                        if (!$model->updateOffer(
                            (int) $editing['id_offer'],
                            $author,
                            $data
                        )) {
                            throw new RuntimeException(
                                'Modification impossible.'
                            );
                        }

                        $_SESSION['offer_success'] =
                            'Votre offre a été modifiée avec succès.';
                    } else {
                        $model->create($publisher, $data);

                        $_SESSION['offer_success'] =
                            'Votre offre a été enregistrée avec succès.';
                    }

                    header('Location: index.php?page=mes-offres');
                    exit;

                } catch (Throwable $e) {
                    error_log($e->getMessage());

                    $errors[] =
                        "Impossible d'enregistrer l'offre.";
                }
            }
        }

        $offres = $model->getMyOffers(
            (int) $publisher['id_user']
        );

        require __DIR__ . '/../Views/offers/publisher.php';
    }
}