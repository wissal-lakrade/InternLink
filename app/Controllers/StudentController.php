<?php

require_once __DIR__ . '/../Middleware/AuthMiddleware.php';
require_once __DIR__ . '/../Models/Offer.php';
require_once __DIR__ . '/../Models/Application.php';

class StudentController
{
    public function dashboard(): void
    {
        AuthMiddleware::requireRole([1]);

        $offerModel = new Offer();
        $applicationModel = new Application();

        $idStudent = $applicationModel->getStudentId(
            (int) $_SESSION['id_user']
        );

        if ($idStudent === null) {
            http_response_code(403);
            exit('Profil étudiant introuvable.');
        }

        $offres = $offerModel->getAvailableOffers();

        $candidatures =
            $applicationModel->getStudentApplications($idStudent);

        $stats = [
            'offres' => count($offres),
            'candidatures' => count($candidatures),
            'entretiens' => 0,
            'acceptees' => 0
        ];

        foreach ($candidatures as $candidature) {

            if ($candidature['statut'] === 'Entretien') {
                $stats['entretiens']++;
            }

            if ($candidature['statut'] === 'Acceptée') {
                $stats['acceptees']++;
            }
        }

        $candidaturesRecentes = array_slice($candidatures, 0, 5);

        $offresRecentes = array_slice($offres, 0, 3);

        require __DIR__ . '/../Views/student/dashboard.php';
    }
}