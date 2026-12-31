<?php
require_once __DIR__ . '/../Models/MentorshipModel.php';

class MentorshipController
{
    public function index(): void
    {
        if (empty($_SESSION['id_user'])) {
            header('Location: index.php?page=connexion');
            exit;
        }
        $model=new MentorshipModel();
        $profile=$model->profile((int)$_SESSION['id_user']);
        if (!$profile) {
            http_response_code(403);
            exit('Accès réservé aux étudiants et aux lauréats.');
        }

        $role=(int)$profile['id_role'];
        $id=(int)($role===1?$profile['id_student']:$profile['id_alumni']);
        if (!$id) {
            http_response_code(403);
            exit('Profil introuvable.');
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
            $action=$_POST['action']??'';
            try {
                if ($role===1 && $action==='request') {
                    $alumni=filter_var($_POST['id_alumni']??'',FILTER_VALIDATE_INT);
                    $message=$_POST['message']??'';
                    $message=is_string($message)?trim($message):'';
                    if (!$alumni || $alumni<1 || $message==='' || mb_strlen($message)>2000) {
                        $_SESSION['mentor_error']='Veuillez saisir un message de 1 à 2 000 caractères.';
                    } elseif ($model->request($id,$alumni,$message)) {
                        $_SESSION['mentor_success']='Demande de mentorat envoyée.';
                    } else {
                        $_SESSION['mentor_error']='Lauréat indisponible ou demande déjà envoyée.';
                    }
                } elseif ($role===3 && $action==='decide') {
                    $request=filter_var($_POST['id_mentorship']??'',FILTER_VALIDATE_INT);
                    $decision=$_POST['decision']??'';
                    if ($request && is_string($decision) && $model->decide($id,$request,$decision)) {
                        $_SESSION['mentor_success']='Demande traitée.';
                    } else {
                        $_SESSION['mentor_error']='Demande introuvable ou déjà traitée.';
                    }
                } else {
                    http_response_code(403);
                    exit('Action non autorisée.');
                }
            } catch (Throwable $e) {
                error_log($e->getMessage());
                $_SESSION['mentor_error']='Impossible de traiter cette demande.';
            }
            header('Location: index.php?page=mentorat&onglet=demandes');
            exit;
        }

        $tab=$role===3 || ($_GET['onglet']??'')==='demandes'?'demandes':'mentors';
        $requests=$model->requests($role,$id);
        $mentors=$role===1 && $tab==='mentors'?$model->mentors($id):[];
        $counts=['En attente'=>0,'Acceptée'=>0,'Refusée'=>0];
        foreach ($requests as $row) {
            if (isset($counts[$row['statut']])) { $counts[$row['statut']]++; }
        }
        require __DIR__ . '/../Views/mentorship/index.php';
    }
}