<?php

class AuthMiddleware
{
    public static function requireLogin(): void
    {
        if (!isset($_SESSION['id_user'])) {
            header('Location: index.php?page=connexion');
            exit;
        }
    }

    public static function requireRole(array $roles): void
    {
        self::requireLogin();

        $idRole = (int) ($_SESSION['id_role'] ?? 0);

        if (!in_array($idRole, $roles, true)) {
            http_response_code(403);
            exit('Accès refusé : vous ne disposez pas des permissions nécessaires.');
        }
    }
}
