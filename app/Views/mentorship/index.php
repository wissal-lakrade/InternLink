<?php
$e=fn($v)=>htmlspecialchars((string)($v??''),ENT_QUOTES,'UTF-8');
$initials=fn($p)=>mb_strtoupper(mb_substr((string)$p['prenom'],0,1).mb_substr((string)$p['nom'],0,1));
$success=$_SESSION['mentor_success']??'';
$error=$_SESSION['mentor_error']??'';
unset($_SESSION['mentor_success'],$_SESSION['mentor_error']);
$statusClass=fn($v)=>$v==='Acceptée'?'good':($v==='Refusée'?'bad':'wait');
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Mentorat | InternLink</title>
<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
:root{--navy:#102747;--green:#17845f;--muted:#718096;--border:#e1e7ee;--light:#f4f7fb}
*{box-sizing:border-box}body{margin:0;background:var(--light);color:var(--navy);font-family:Manrope,Arial,sans-serif}
a{text-decoration:none;color:inherit}.sidebar{position:fixed;inset:0 auto 0 0;width:245px;background:var(--navy);color:white;padding:32px 18px;overflow:auto}
.brand{display:block;font-size:27px;font-weight:800;margin:0 14px 45px}.brand span{color:#65d7aa}
.user-box{margin:0 8px 25px;background:#ffffff12;padding:17px;border-radius:12px;overflow-wrap:anywhere}.user-box small{color:#b6c2d4}
.avatar{display:grid;place-items:center;width:44px;height:44px;border-radius:50%;background:#d9f5e9;color:var(--green);font-weight:800;margin-bottom:12px}
.nav-link{display:block;padding:14px 16px;margin:5px 0;border-radius:8px;font-size:14px;font-weight:600;color:#bac7d9}.nav-link:hover,.nav-link.active{background:#23473f;color:white}
.main{margin-left:245px;min-height:100vh}.topbar{padding:20px 38px;background:white;border-bottom:1px solid var(--border);display:flex;justify-content:space-between;align-items:center}.topbar a{font-size:13px;color:var(--green);font-weight:700}
.content{max-width:1200px;margin:auto;padding:36px}.eyebrow{font-size:12px;letter-spacing:2px;color:var(--green);font-weight:800}h1{font-size:32px;margin:8px 0;letter-spacing:-1px}h2{font-size:18px;margin:0}
.subtitle{font-size:14px;color:var(--muted);margin-bottom:26px;line-height:1.6}
.stats{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px;margin-bottom:24px}.stat{background:white;border:1px solid var(--border);border-radius:13px;padding:18px}.stat span{font-size:12px;color:var(--muted)}.stat strong{display:block;font-size:29px;margin-top:6px}
.tabs{display:flex;gap:10px;margin-bottom:20px;flex-wrap:wrap}.tab{padding:10px 14px;border-radius:8px;background:white;border:1px solid var(--border);font-weight:700;font-size:13px}.tab.active{background:var(--navy);color:white}
.grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:18px}.card{background:white;border:1px solid var(--border);border-radius:15px;padding:24px;margin-bottom:16px;box-shadow:0 5px 22px #10274707;min-width:0}.grid .card{margin-bottom:0}
.header{display:flex;align-items:flex-start;justify-content:space-between;gap:12px}.identity{display:flex;align-items:center;gap:13px}.identity .avatar{flex-shrink:0;margin:0;width:49px;height:49px}
.meta{font-size:12px;color:var(--muted);margin:6px 0;overflow-wrap:anywhere}.info{margin:17px 0;padding:13px;background:#f4f7fb;border-radius:8px;font-size:13px;color:#425670;line-height:1.6;overflow-wrap:anywhere}
.badge{display:inline-block;padding:7px 12px;font-size:11px;font-weight:800;border-radius:20px;white-space:nowrap}.good{background:#e4f5eb;color:#16825d}.wait{background:#fff3d8;color:#956412}.bad{background:#fee9e9;color:#a92e2e}
label{display:block;font-size:12px;font-weight:700;margin-top:12px;margin-bottom:8px}textarea{width:100%;border:1px solid var(--border);border-radius:8px;background:#fcfdff;padding:11px;font:inherit;font-size:13px;min-height:95px;resize:vertical;color:var(--navy)}
textarea:focus{outline:2px solid #17845f55}.btn{display:inline-block;border:0;border-radius:8px;background:var(--green);color:white;cursor:pointer;font:inherit;font-size:12px;font-weight:800;padding:12px 15px}.btn:hover{filter:brightness(.93)}.btn.reject{color:#a92e2e;background:#fff1f1;border:1px solid #f5cccc}
.actions{display:flex;align-items:center;justify-content:flex-end;gap:10px;margin-top:14px;flex-wrap:wrap}
.message{white-space:pre-wrap;overflow-wrap:anywhere;font-size:13px;line-height:1.7;color:#425670}.contact{padding:13px;border-radius:8px;background:#e8f6ef;color:#176c4d;font-size:13px;overflow-wrap:anywhere}
.notice,.error{padding:14px 18px;margin-bottom:18px;border-radius:9px;font-size:13px;background:#e7f6ee;color:#176c4d}.error{background:#fff0f0;color:#a92e2e}
.empty{text-align:center;padding:45px 20px;grid-column:1/-1}.empty p{color:var(--muted);font-size:14px}
@media(max-width:850px){.sidebar{position:relative;width:100%;padding:18px}.brand{margin-bottom:15px}.main{margin:0}.content,.topbar{padding:20px}.grid{grid-template-columns:1fr}.stats{grid-template-columns:repeat(3,minmax(0,1fr));gap:8px}.stat{padding:10px}.header{flex-wrap:wrap}}
</style></head><body>
<aside class="sidebar">
<a class="brand" href="index.php">Intern<span>Link</span></a>
<div class="user-box"><div class="avatar"><?= $e($initials($profile)) ?></div><strong><?= $e($profile['prenom'].' '.$profile['nom']) ?></strong><p><small><?= $role===1?'Espace étudiant':'Espace lauréat' ?></small></p></div>
<a class="nav-link" href="index.php?page=profil">Mon profil</a>
<?php if ($role===1): ?>
<a class="nav-link" href="index.php?page=offres">Découvrir les offres</a>
<a class="nav-link active" href="index.php?page=mentorat">Mentorat</a>
<?php else: ?>
<a class="nav-link" href="index.php?page=publier-offre">Publier une offre</a>
<a class="nav-link" href="index.php?page=mes-offres">Mes offres</a>
<a class="nav-link active" href="index.php?page=mentorat">Mentorat</a>
<?php endif; ?>
<a class="nav-link" href="index.php">Accueil</a>
<a class="nav-link" href="index.php?page=deconnexion">Déconnexion</a>
</aside>
<div class="main"><header class="topbar"><strong>Espace mentorat</strong><a href="index.php?page=profil">Mon compte</a></header>
<main class="content"><span class="eyebrow">ACCOMPAGNEMENT</span>
<h1><?= $role===1?'Trouver un mentor':'Accompagner les étudiants' ?></h1>
<p class="subtitle"><?= $role===1?'Échangez avec les lauréats pour préparer votre projet professionnel.':'Partagez votre expérience et répondez aux demandes de mentorat.' ?></p>
<?php if ($success): ?><div class="notice"><?= $e($success) ?></div><?php endif; ?>
<?php if ($error): ?><div class="error"><?= $e($error) ?></div><?php endif; ?>
<div class="stats"><?php foreach (['En attente','Acceptée','Refusée'] as $status): ?><div class="stat"><span><?= $e($status) ?></span><strong><?= $counts[$status] ?></strong></div><?php endforeach; ?></div>
<?php if ($role===1): ?><nav class="tabs"><a class="tab <?= $tab==='mentors'?'active':'' ?>" href="index.php?page=mentorat">Lauréats disponibles</a><a class="tab <?= $tab==='demandes'?'active':'' ?>" href="index.php?page=mentorat&amp;onglet=demandes">Mes demandes</a></nav><?php endif; ?>
<?php if ($tab==='mentors'): ?>
<div class="grid">
<?php if (!$mentors): ?><section class="card empty"><h2>Aucun lauréat disponible</h2><p>Les profils des lauréats actifs apparaîtront ici.</p></section><?php endif; ?>
<?php foreach ($mentors as $m): ?><article class="card">
<div class="header"><div class="identity"><div class="avatar"><?= $e($initials($m)) ?></div><div><h2><?= $e($m['prenom'].' '.$m['nom']) ?></h2><p class="meta"><?= $e($m['poste'] ?: 'Lauréat InternLink') ?><?= $m['entreprise']?' · '.$e($m['entreprise']):'' ?></p></div></div>
<?php if ($m['demande_statut']): ?><span class="badge <?= $statusClass($m['demande_statut']) ?>"><?= $e($m['demande_statut']) ?></span><?php endif; ?></div>
<?php if ($m['formation']||$m['universite']||$m['experience']): ?><div class="info">
<?php if ($m['formation']): ?><div><strong>Formation :</strong> <?= $e($m['formation']) ?></div><?php endif; ?>
<?php if ($m['universite']): ?><div><strong>Université :</strong> <?= $e($m['universite']) ?></div><?php endif; ?>
<?php if ($m['experience']): ?><div><strong>Expérience :</strong> <?= $e($m['experience']) ?></div><?php endif; ?>
</div><?php endif; ?>
<?php if (!$m['demande_statut']): ?><form method="POST" action="index.php?page=mentorat">
<input type="hidden" name="csrf_token" value="<?= $e($_SESSION['csrf_token']) ?>">
<input type="hidden" name="action" value="request"><input type="hidden" name="id_alumni" value="<?= (int)$m['id_alumni'] ?>">
<label for="message-<?= (int)$m['id_alumni'] ?>">Votre message</label>
<textarea id="message-<?= (int)$m['id_alumni'] ?>" name="message" maxlength="2000" required placeholder="Présentez-vous et expliquez vos objectifs..."></textarea>
<div class="actions"><button type="submit" class="btn">Demander un mentorat</button></div></form>
<?php else: ?><p class="meta">Une demande a déjà été envoyée. Retrouvez son état dans Mes demandes.</p><?php endif; ?></article><?php endforeach; ?>
</div>
<?php else: ?>
<?php if (!$requests): ?><section class="card empty"><h2>Aucune demande de mentorat</h2><p><?= $role===1?'Vos demandes apparaîtront ici.':'Les demandes des étudiants apparaîtront ici.' ?></p></section><?php endif; ?>
<?php foreach ($requests as $r): ?><article class="card"><div class="header"><div class="identity"><div class="avatar"><?= $e($initials($r)) ?></div><div><h2><?= $e($r['prenom'].' '.$r['nom']) ?></h2><p class="meta">Demande du <?= $e(substr((string)$r['date_demande'],0,10)) ?></p></div></div><span class="badge <?= $statusClass($r['statut']) ?>"><?= $e($r['statut']) ?></span></div>
<p class="message"><?= $e($r['message']) ?></p>
<?php if ($r['contact']): ?><div class="contact">Contact : <a href="mailto:<?= $e($r['contact']) ?>"><?= $e($r['contact']) ?></a></div><?php endif; ?>
<?php if ($role===3 && $r['statut']==='En attente'): ?><form method="POST" action="index.php?page=mentorat" class="actions">
<input type="hidden" name="csrf_token" value="<?= $e($_SESSION['csrf_token']) ?>"><input type="hidden" name="action" value="decide"><input type="hidden" name="id_mentorship" value="<?= (int)$r['id_mentorship'] ?>">
<button type="submit" name="decision" value="Refusée" class="btn reject">Refuser</button><button type="submit" name="decision" value="Acceptée" class="btn">Accepter</button></form><?php endif; ?>
</article><?php endforeach; ?>
<?php endif; ?>
</main></div></body></html>