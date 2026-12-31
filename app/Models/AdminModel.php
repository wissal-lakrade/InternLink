<?php
require_once __DIR__ . '/../../config/Database.php';

class AdminModel
{
    private PDO $db;
    public function __construct() { $this->db = Database::getConnection(); }

    public function admin(int $id): array|false
    {
        $q=$this->db->prepare("SELECT id_user, nom, prenom FROM users
            WHERE id_user=:id AND id_role=5 AND statut='Actif'");
        $q->execute(['id'=>$id]);
        return $q->fetch(PDO::FETCH_ASSOC);
    }

    public function roles(): array
    {
        return $this->db->query("SELECT id_role, nom_role FROM roles ORDER BY id_role")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function users(string $search, int $role): array
    {
        $sql="SELECT u.id_user,u.nom,u.prenom,u.email,u.statut,u.id_role,u.date_creation,r.nom_role
              FROM users u JOIN roles r ON r.id_role=u.id_role WHERE 1=1";
        $params=[];
        if ($search !== '') {
            $sql.=" AND (u.nom ILIKE :s1 OR u.prenom ILIKE :s2 OR u.email ILIKE :s3)";
            $params=['s1'=>'%'.$search.'%','s2'=>'%'.$search.'%','s3'=>'%'.$search.'%'];
        }
        if ($role > 0) { $sql.=" AND u.id_role=:role"; $params['role']=$role; }
        $sql.=" ORDER BY u.date_creation DESC,u.id_user DESC";
        $q=$this->db->prepare($sql);
        $q->execute($params);
        return $q->fetchAll(PDO::FETCH_ASSOC);
    }

    private function inactiveStatus(): string
    {
        $q=$this->db->query("SELECT pg_get_constraintdef(oid) FROM pg_constraint
                           WHERE conrelid='users'::regclass AND contype='c'");
        foreach ($q->fetchAll(PDO::FETCH_COLUMN) as $definition) {
            if (stripos($definition,'statut')===false) { continue; }
            preg_match_all("/'((?:[^']|'')*)'/",$definition,$matches);
            foreach ($matches[1] as $value) {
                if (preg_match('/^(inact|suspend|bloqu|d[eé]sactiv)/iu',$value)) {
                    return str_replace("''","'",$value);
                }
            }
        }
        return 'Inactif';
    }

    public function setState(int $id, string $action): bool
    {
        if (!in_array($action,['activate','suspend'],true)) { return false; }
        $status=$action==='activate'?'Actif':$this->inactiveStatus();
        // Les comptes administrateurs ne sont jamais modifiés ici.
        $q=$this->db->prepare("UPDATE users SET statut=:status
              WHERE id_user=:id AND id_role<>5");
        $q->execute(['status'=>$status,'id'=>$id]);
        return $q->rowCount()===1;
    }

    public function stats(): array
    {
        $users=$this->db->query("SELECT statut, COUNT(*) FROM users GROUP BY statut")->fetchAll(PDO::FETCH_KEY_PAIR);
        $roles=$this->db->query("SELECT r.nom_role,COUNT(u.id_user) FROM roles r
                LEFT JOIN users u ON u.id_role=r.id_role GROUP BY r.id_role,r.nom_role
                ORDER BY r.id_role")->fetchAll(PDO::FETCH_KEY_PAIR);
        $offers=$this->db->query("SELECT statut,COUNT(*) FROM internship_offers GROUP BY statut")->fetchAll(PDO::FETCH_KEY_PAIR);
        $applications=$this->db->query("SELECT statut,COUNT(*) FROM applications GROUP BY statut")->fetchAll(PDO::FETCH_KEY_PAIR);
        $stages=null;
        if ($this->db->query("SELECT to_regclass('internships')")->fetchColumn()) {
            $stages=(int)$this->db->query("SELECT COUNT(*) FROM internships")->fetchColumn();
        }
        return compact('users','roles','offers','applications','stages');
    }
}