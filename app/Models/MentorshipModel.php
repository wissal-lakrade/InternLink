<?php
require_once __DIR__ . '/../../config/Database.php';

class MentorshipModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function profile(int $user): array|false
    {
        $q = $this->db->prepare("SELECT u.id_user, u.nom, u.prenom, u.id_role,
             s.id_student, a.id_alumni FROM users u
             LEFT JOIN student_profiles s ON s.id_user=u.id_user
             LEFT JOIN alumni_profiles a ON a.id_user=u.id_user
             WHERE u.id_user=:id AND u.statut='Actif' AND u.id_role IN (1,3)");
        $q->execute(['id'=>$user]);
        return $q->fetch(PDO::FETCH_ASSOC);
    }

    public function mentors(int $student): array
    {
        // Les informations facultatives sont lues sans imposer de nouvelles colonnes.
        $q = $this->db->prepare("SELECT a.id_alumni,u.nom,u.prenom,
            COALESCE(to_jsonb(a)->>'poste_actuel','') AS poste,
            COALESCE(to_jsonb(a)->>'entreprise_actuelle','') AS entreprise,
            COALESCE(to_jsonb(a)->>'formation',to_jsonb(a)->>'diplome','') AS formation,
            COALESCE(to_jsonb(a)->>'universite','') AS universite,
            COALESCE(to_jsonb(a)->>'experience','') AS experience,
            (SELECT m.statut FROM mentorship m
             WHERE m.id_student=:student AND m.id_alumni=a.id_alumni
             ORDER BY m.date_demande DESC,m.id_mentorship DESC LIMIT 1) AS demande_statut
            FROM alumni_profiles a JOIN users u ON u.id_user=a.id_user
            WHERE u.id_role=3 AND u.statut='Actif' ORDER BY u.nom,u.prenom");
        $q->execute(['student'=>$student]);
        return $q->fetchAll(PDO::FETCH_ASSOC);
    }

    public function requests(int $role,int $profile): array
    {
        if ($role === 1) {
            $q=$this->db->prepare("SELECT m.id_mentorship,m.message,m.statut,m.date_demande,
                    u.nom,u.prenom,CASE WHEN m.statut='Acceptée' AND u.statut='Actif' THEN u.email ELSE NULL END AS contact
                FROM mentorship m JOIN alumni_profiles a ON a.id_alumni=m.id_alumni
                JOIN users u ON u.id_user=a.id_user WHERE m.id_student=:id
                ORDER BY m.date_demande DESC,m.id_mentorship DESC");
        } else {
            $q=$this->db->prepare("SELECT m.id_mentorship,m.message,m.statut,m.date_demande,
                    u.nom,u.prenom,CASE WHEN m.statut='Acceptée' AND u.statut='Actif' THEN u.email ELSE NULL END AS contact
                FROM mentorship m JOIN student_profiles s ON s.id_student=m.id_student
                JOIN users u ON u.id_user=s.id_user WHERE m.id_alumni=:id
                ORDER BY m.date_demande DESC,m.id_mentorship DESC");
        }
        $q->execute(['id'=>$profile]);
        return $q->fetchAll(PDO::FETCH_ASSOC);
    }

    public function request(int $student, int $alumni, string $message): bool
    {
        $this->db->beginTransaction();
        try {
            // Verrouille le profil étudiant pour éviter les demandes en double.
            $q=$this->db->prepare("SELECT id_student FROM student_profiles WHERE id_student=:id FOR UPDATE");
            $q->execute(['id'=>$student]);
            if (!$q->fetchColumn()) {
                $this->db->rollBack();
                return false;
            }
            $q=$this->db->prepare("INSERT INTO mentorship (id_student,id_alumni,message)
                SELECT :student,a.id_alumni,:message FROM alumni_profiles a
                JOIN users u ON u.id_user=a.id_user
                WHERE a.id_alumni=:alumni AND u.id_role=3 AND u.statut='Actif'
                AND NOT EXISTS (SELECT 1 FROM mentorship m
                  WHERE m.id_student=:check_student AND m.id_alumni=a.id_alumni)");
            $q->execute(['student'=>$student,'message'=>$message,'alumni'=>$alumni,'check_student'=>$student]);
            $ok=$q->rowCount()===1;
            $this->db->commit();
            return $ok;
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) { $this->db->rollBack(); }
            throw $e;
        }
    }

    public function decide(int $alumni,int $request,string $decision): bool
    {
        if (!in_array($decision,['Acceptée','Refusée'],true)) { return false; }
        $q=$this->db->prepare("UPDATE mentorship SET statut=:decision
            WHERE id_mentorship=:request AND id_alumni=:alumni AND statut='En attente'");
        $q->execute(['decision'=>$decision,'request'=>$request,'alumni'=>$alumni]);
        return $q->rowCount()===1;
    }
}