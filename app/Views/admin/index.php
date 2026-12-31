<?php
$e=fn($v)=>htmlspecialchars((string)($v??''),ENT_QUOTES,'UTF-8');
$totalUsers=array_sum($stats['users']);
$totalOffers=array_sum($stats['offers']);
$totalApplications=array_sum($stats['applications']);
$activeUsers=(int)($stats['users']['Actif']??0);
$success=$_SESSION['admin_success']??'';
$error=$_SESSION['admin_error']??'';
unset($_SESSION['admin_success'],$_SESSION['admin_error']);
?>
<!DOCTYPE html>
<html lang="fr"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Administration | InternLink</title>
<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
:root{--navy:#102747;--green:#17845f;--muted:#718096;--border:#e1e7ee;--light:#f4f7fb}
*{box-sizing:border-box}body{margin:0;background:var(--light);color:var(--navy);font-family:Manrope,Arial,sans-serif}
a{text-decoration:none;color:inherit}.sidebar{position:fixed;inset:0 auto 0 0;width:245px;background:var(--navy);color:white;padding:32px 18px}
.brand{display:block;font-weight:800;font-size:27px;margin:0 14px 45px}.brand span{color:#65d7aa}.user-box{margin:0 8px 25px;background:#ffffff12;padding:17px;border-radius:12px;overflow-wrap:anywhere}.user-box small{color:#b6c2d4}
.avatar{display:grid;place-items:center;width:44px;height:44px;border-radius:50%;background:#d9f5e9;color:var(--green);font-weight:800;margin-bottom:12px}
.nav-link{display:block;padding:14px 16px;margin:5px 0;border-radius:8px;font-size:14px;color:#bac7d9;font-weight:600}.nav-link:hover,.nav-link.active{background:#23473f;color:white}
.main{margin-left:245px;min-height:100vh}.topbar{padding:20px 38px;background:white;border-bottom:1px solid var(--border);display:flex;justify-content:space-between;align-items:center}
.topbar a{font-size:13px;color:var(--green);font-weight:700}.content{max-width:1300px;margin:auto;padding:36px}.eyebrow{font-size:12px;font-weight:800;letter-spacing:2px;color:var(--green)}
h1{font-size:32px;letter-spacing:-1px;margin:8px 0}h2{font-size:18px;margin:0 0 20px}.subtitle{color:var(--muted);font-size:14px;margin-bottom:26px}
.stats{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px;margin-bottom:24px}.stat{border:1px solid var(--border);border-radius:13px;background:white;padding:18px}.stat span{font-size:12px;color:var(--muted)}.stat strong{display:block;font-size:30px;margin-top:6px}
.stat small{font-size:11px;color:var(--green)}.card{background:white;border:1px solid var(--border);border-radius:15px;padding:24px;margin-bottom:18px;box-shadow:0 5px 22px #10274707}.charts{display:grid;grid-template-columns:1fr 1fr;gap:18px}
.bar-row{display:grid;grid-template-columns:minmax(100px,125px) 1fr 28px;gap:12px;align-items:center;margin:14px 0;font-size:12px}.bar-bg{height:10px;background:#edf2f7;border-radius:8px;overflow:hidden}.bar-fill{height:100%;background:var(--green);border-radius:8px}.bar-count{text-align:right;font-weight:800}.muted{font-size:12px;color:var(--muted)}
.filters{display:flex;gap:12px;align-items:center;flex-wrap:wrap;margin-bottom:20px}input,select{font:inherit;font-size:13px;padding:11px 13px;border:1px solid var(--border);border-radius:8px;background:white;color:var(--navy)}
input{flex:1;min-width:180px}.btn{display:inline-block;border:0;border-radius:8px;background:var(--green);color:white;cursor:pointer;font:inherit;font-size:12px;font-weight:800;padding:11px 15px}
.btn.suspend{color:#a92e2e;background:#fff1f1;border:1px solid #f5cccc}.btn.secondary{background:#eef3f9;color:var(--navy)}.btn:hover{filter:brightness(.94)}
.table-wrap{overflow:auto}table{width:100%;border-collapse:collapse;text-align:left;font-size:13px;white-space:nowrap}
th{padding:14px 12px;color:var(--muted);background:#f4f7fb;font-size:12px}td{padding:15px 12px;border-bottom:1px solid var(--border)}tr:last-child td{border-bottom:0}
.badge{display:inline-block;border-radius:20px;padding:7px 12px;background:#edf2f7;font-size:11px;font-weight:800}.good{background:#e4f5eb;color:#16825d}.bad{background:#fee9e9;color:#a92e2e}
.notice,.error{padding:14px 18px;margin-bottom:18px;border-radius:9px;font-size:13px;background:#e7f6ee;color:#176c4d}.error{background:#fff0f0;color:#a92e2e}
.empty{text-align:center;padding:25px;color:var(--muted)}
@media(max-width:900px){.sidebar{position:relative;width:100%;padding:18px}.brand{margin-bottom:15px}.main{margin:0}.content,.topbar{padding:20px}.stats{grid-template-columns:repeat(2,minmax(0,1fr))}.charts{grid-template-columns:1fr}}
</style></head><body>
<aside class="sidebar"><a href="index.php" class="brand">Intern<span>Link</span></a>
<div class="user-box"><div class="avatar"><?= $e(mb_strtoupper(mb_substr($admin['prenom'],0,1).mb_substr($admin['nom'],0,1))) ?></div><strong><?= $e($admin['prenom'].' '.$admin['nom']) ?></strong><p><small>Espace administrateur</small></p></div>
<a class="nav-link <?= $tab==='dashboard'?'active':'' ?>" href="index.php?page=administration">Tableau de bord</a>
<a class="nav-link <?= $tab==='utilisateurs'?'active':'' ?>" href="index.php?page=administration&amp;onglet=utilisateurs">Gestion des utilisateurs</a>
<a class="nav-link" href="index.php">Accueil</a><a class="nav-link" href="index.php?page=deconnexion">Déconnexion</a></aside>
<div class="main"><header class="topbar"><strong>Administration InternLink</strong><a href="index.php?page=deconnexion">Déconnexion</a></header>
<main class="content"><span class="eyebrow">ADMINISTRATION</span>
<h1><?= $tab==='dashboard'?'Tableau de bord':'Gestion des utilisateurs' ?></h1>
<p class="subtitle"><?= $tab==='dashboard'?'Suivez les indicateurs de votre plateforme en temps réel.':'Recherchez les comptes et gérez leur accès à la plateforme.' ?></p>
<?php if ($success): ?><div class="notice"><?= $e($success) ?></div><?php endif; ?>
<?php if ($error): ?><div class="error"><?= $e($error) ?></div><?php endif; ?>
<?php if ($tab==='dashboard'): ?>
<div class="stats">
<div class="stat"><span>Utilisateurs</span><strong><?= $totalUsers ?></strong><small><?= $activeUsers ?> actifs</small></div>
<div class="stat"><span>Offres</span><strong><?= $totalOffers ?></strong><small><?= (int)($stats['offers']['Active']??0) ?> actives</small></div>
<div class="stat"><span>Candidatures</span><strong><?= $totalApplications ?></strong><small><?= (int)($stats['applications']['Acceptée']??0) ?> acceptées</small></div>
<div class="stat"><span>Stages suivis</span><strong><?= $stats['stages'] === null ? '—' : $stats['stages'] ?></strong><small><?= $stats['stages']===null?'Donnée indisponible':'Total enregistré' ?></small></div>
</div>
<div class="charts">
<?php foreach (['roles'=>'Utilisateurs par rôle','offers'=>'Répartition des offres','applications'=>'État des candidatures','users'=>'État des comptes'] as $key=>$heading):
$values=$stats[$key]; $sum=array_sum($values); ?>
<section class="card"><h2><?= $e($heading) ?></h2>
<?php if (!$values): ?><p class="muted">Aucune donnée enregistrée.</p><?php endif; ?>
<?php foreach ($values as $label=>$value): ?>
<div class="bar-row"><span><?= $e($label) ?></span><div class="bar-bg"><div class="bar-fill" style="width:<?= $sum?round($value*100/$sum,2):0 ?>%"></div></div><span class="bar-count"><?= (int)$value ?></span></div>
<?php endforeach; ?></section><?php endforeach; ?>
</div>
<p><a class="btn" href="index.php?page=administration&amp;onglet=utilisateurs">Gérer les utilisateurs</a></p>
<?php else: ?>
<section class="card">
<form class="filters" method="GET" action="index.php">
<input type="hidden" name="page" value="administration"><input type="hidden" name="onglet" value="utilisateurs">
<input name="recherche" value="<?= $e($search) ?>" placeholder="Nom, prénom ou adresse email" aria-label="Rechercher un utilisateur">
<select name="role" aria-label="Rôle"><option value="0">Tous les rôles</option><?php foreach ($roles as $r): ?>
<option value="<?= (int)$r['id_role'] ?>" <?= $role===(int)$r['id_role']?'selected':'' ?>><?= $e($r['nom_role']) ?></option><?php endforeach; ?></select>
<button class="btn" type="submit">Rechercher</button><a class="btn secondary" href="index.php?page=administration&amp;onglet=utilisateurs">Réinitialiser</a>
</form>
<p class="muted"><?= count($users) ?> utilisateur(s) trouvé(s)</p>
<div class="table-wrap"><table><thead><tr><th>Utilisateur</th><th>Adresse email</th><th>Rôle</th><th>Statut</th><th>Action</th></tr></thead><tbody>
<?php foreach ($users as $u): ?><tr>
<td><strong><?= $e($u['prenom'].' '.$u['nom']) ?></strong><br><span class="muted"><?= $e(substr((string)$u['date_creation'],0,10)) ?></span></td>
<td><?= $e($u['email']) ?></td><td><?= $e($u['nom_role']) ?></td><td><span class="badge <?= $u['statut']==='Actif'?'good':'bad' ?>"><?= $e($u['statut']) ?></span></td>
<td><?php if ((int)$u['id_role']===5): ?><span class="muted">Compte protégé</span><?php else: ?>
<form method="POST" action="index.php?page=administration&amp;onglet=utilisateurs" onsubmit="return confirm('Confirmer la modification de cet accès ?');">
<input type="hidden" name="csrf_token" value="<?= $e($_SESSION['csrf_token']) ?>"><input type="hidden" name="id_user" value="<?= (int)$u['id_user'] ?>">
<?php if ($u['statut']==='Actif'): ?><button name="action" value="suspend" class="btn suspend">Suspendre</button><?php else: ?><button name="action" value="activate" class="btn">Réactiver</button><?php endif; ?>
</form><?php endif; ?></td></tr><?php endforeach; ?>
<?php if (!$users): ?><tr><td colspan="5" class="empty">Aucun résultat.</td></tr><?php endif; ?></tbody></table></div></section>
<?php endif; ?></main></div></body></html>