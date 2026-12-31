<?php
require_once __DIR__ . '/../Models/AdminModel.php';

class AdminController
{
    public function index(): void
    {
        if (empty($_SESSION['id_user'])) {
            header('Location: index.php?page=connexion');
            exit;
        }
        $model=new AdminModel();
        $admin=$model->admin((int)$_SESSION['id_user']);
        if (!$admin) {
            http_response_code(403);
            exit('Accès réservé aux administrateurs.');
        }
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token']=bin2hex(random_bytes(32));
        }
        if ($_SERVER['REQUEST_METHOD']==='POST') {
            $token=$_POST['csrf_token']??'';
            if (!is_string($token)||!hash_equals($_SESSION['csrf_token'],$token)) {
                http_response_code(403);
                exit('Requête non autorisée.');
            }
            $id=filter_var($_POST['id_user']??'',FILTER_VALIDATE_INT);
            $action=$_POST['action']??'';
            try {
                if (!$id || !is_string($action) || !$model->setState($id,$action)) {
                    $_SESSION['admin_error']='Compte introuvable ou protégé.';
                } else {
                    $_SESSION['admin_success']=$action==='activate'
                        ? 'Compte réactivé.' : 'Compte suspendu.';
                }
            } catch (Throwable $e) {
                error_log($e->getMessage());
                $_SESSION['admin_error']='Impossible de modifier ce compte.';
            }
            header('Location: index.php?page=administration&onglet=utilisateurs');
            exit;
        }

        $tab=($_GET['onglet']??'')==='utilisateurs'?'utilisateurs':'dashboard';
        $search=$_GET['recherche']??'';
        $search=is_string($search)?trim(mb_substr($search,0,100)):'';
        $role=filter_var($_GET['role']??0,FILTER_VALIDATE_INT);
        $role=$role && $role>0 ? $role : 0;
        $stats=$model->stats();
        $roles=$model->roles();
        $users=$tab==='utilisateurs'?$model->users($search,$role):[];
        require __DIR__ . '/../Views/admin/index.php';
    }
}