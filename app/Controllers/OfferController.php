<?php

require_once __DIR__ . '/../Models/Offer.php';
require_once __DIR__ . '/../Models/Application.php';

class OfferController
{
    public function index(): void
    {
        if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
        $filters = [];

        foreach (['recherche', 'type', 'domaine', 'ville', 'mode'] as $key) {
            $value = $_GET[$key] ?? '';
            $filters[$key] = is_string($value) ? trim($value) : '';
        }

        $offerModel = new Offer();

        $offres = $offerModel->getAvailableOffers($filters);

        $allOffres = $offerModel->getAvailableOffers();

        $domaines = array_unique(array_filter(
            array_column($allOffres, 'domaine')
        ));

        $villes = array_unique(array_filter(
            array_column($allOffres, 'lieu')
        ));

        $modes = array_unique(array_filter(
            array_column($allOffres, 'mode_travail')
        ));

        sort($domaines);
        sort($villes);
        sort($modes);
        $appliedOfferIds = [];

if (
    isset($_SESSION['id_user']) &&
    (int) ($_SESSION['id_role'] ?? 0) === 1
) {
    $applicationModel = new Application();

    $idStudent = $applicationModel->getStudentId(
        (int) $_SESSION['id_user']
    );

    if ($idStudent !== null) {
        $appliedOfferIds =
            $applicationModel->getAppliedOfferIds($idStudent);
    }
}

        require __DIR__ . '/../Views/offers/offres.php';
    }
}