<?php
$e = fn($v) => htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8');
$labels = ['En attente'=>'En attente', 'En cours d examen'=>'En cours d’examen',
           'Entretien'=>'Entretien', 'Acceptée'=>'Acceptée', 'Refusée'=>'Refusée'];
$success = $_SESSION['recruitment_success'] ?? '';
$error = $_SESSION['recruitment_error'] ?? '';
unset($_SESSION['recruitment_success'], $_SESSION['recruitment_error']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Candidatures reçues | InternLink</title>
<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
:root{--navy:#102747;--green:#17845f;--muted:#718096;--border:#e1e7ee;--light:#f4f7fb}
*{box-sizing:border-box}body{margin:0;background:var(--light);color:var(--navy);font-family:Manrope,Arial,sans-serif}
a{text-decoration:none;color:inherit}.sidebar{position:fixed;inset:0 auto 0 0;width:245px;background:var(--navy);color:white;padding:32px 18px}
.brand{display:block;font-weight:800;font-size:27px;margin:0 14px 45px}.brand span{color:#65d7aa}
.user-box{margin:0 8px 25px;background:#ffffff12;padding:17px;border-radius:12px;overflow-wrap:anywhere}
.avatar{display:grid;place-items:center;width:44px;height:44px;border-radius:50%;background:#d9f5e9;color:var(--green);font-weight:800;margin-bottom:12px}
.user-box small{color:#b6c2d4}.nav-link{display:block;padding:14px 16px;margin:5px 0;border-radius:8px;font-size:14px;color:#bac7d9;font-weight:600}
.nav-link:hover,.nav-link.active{background:#23473f;color:white}.main{margin-left:245px;min-height:100vh}
.topbar{padding:20px 38px;background:white;border-bottom:1px solid var(--border);display:flex;justify-content:space-between;align-items:center}.topbar a{font-size:13px;color:var(--green);font-weight:700}
.content{max-width:1200px;margin:auto;padding:36px}.eyebrow{font-size:12px;font-weight:800;letter-spacing:2px;color:var(--green)}
h1{font-size:32px;letter-spacing:-1px;margin:8px 0}h2{font-size:19px;margin:0}.subtitle{color:var(--muted);font-size:14px;margin-bottom:26px}
.stats{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px;margin-bottom:24px}.stat{border:1px solid var(--border);border-radius:13px;background:white;padding:17px}
.stat span{font-size:12px;color:var(--muted)}.stat strong{display:block;font-size:29px;margin-top:6px}
.filters{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:20px}.filter{border:1px solid var(--border);padding:9px 13px;border-radius:7px;font-size:12px;background:white}.filter.active{background:var(--navy);color:white}
.card{background:white;border:1px solid var(--border);border-radius:15px;padding:24px;margin-bottom:16px;box-shadow:0 5px 22px #10274707}
.head{display:flex;justify-content:space-between;align-items:start;gap:12px}.identity{display:flex;align-items:center;gap:14px}.identity .avatar{flex-shrink:0;margin:0}
.meta{font-size:12px;color:var(--muted);margin:5px 0;overflow-wrap:anywhere}.status{border-radius:30px;padding:7px 12px;background:#edf2f7;font-size:11px;font-weight:800;white-space:nowrap}
.status.good{background:#e4f5eb;color:#16825d}.status.wait{background:#fff3d8;color:#956412}.status.bad{background:#fee9e9;color:#a92e2e}
.offer{background:#f4f7fb;border-radius:9px;margin:18px 0;padding:14px;font-size:13px}.letter{font-size:13px;line-height:1.7;white-space:pre-wrap;overflow-wrap:anywhere;color:#485b70}
details{border-bottom:1px solid var(--border);padding-bottom:15px;margin-bottom:14px}summary{cursor:pointer;font-weight:700;font-size:13px;color:var(--green)}
.actions{display:flex;align-items:center;gap:10px;flex-wrap:wrap;justify-content:space-between}.decisions{display:flex;gap:8px;align-items:center;flex-wrap:wrap}
.btn{display:inline-block;border:0;border-radius:8px;background:var(--green);color:white;cursor:pointer;font:inherit;font-size:12px;font-weight:800;padding:12px 15px}
.btn.secondary{background:white;color:var(--green);border:1px solid #cbded4}.btn:hover{filter:brightness(.92)}
select{font:inherit;font-size:12px;color:var(--navy);padding:11px 12px;border:1px solid var(--border);border-radius:7px;max-width:100%;background:white}
.notice,.error{padding:14px 18px;margin-bottom:18px;border-radius:9px;font-size:13px;background:#e7f6ee;color:#176c4d}.error{background:#fff0f0;color:#a92e2e}
.empty{text-align:center;padding:50px 20px}.empty p{color:var(--muted)}
@media(max-width:850px){.sidebar{position:relative;width:100%;padding:18px}.brand{margin-bottom:15px}.main{margin:0}.content,.topbar{padding:20px}.stats{grid-template-columns:repeat(2,minmax(0,1fr))}.head{flex-wrap:wrap}}
</style>
</head>
<body>
<aside class="sidebar">
<a href="index.php" class="brand">Intern<span>Link</span></a>
<div class="user-box"><div class="avatar"><?= $e(mb_strtoupper(mb_substr($company['nom_entreprise'],0,2))) ?></div><strong><?= $e($company['nom_entreprise']) ?></strong><p><small>Espace entreprise</small></p></div>
<a class="nav-link" href="index.php?page=profil">Mon profil</a>
<a class="nav-link" href="index.php?page=publier-offre">Publier une offre</a>
<a class="nav-link" href="index.php?page=mes-offres">Mes offres</a>
<a class="nav-link active" href="index.php?page=candidatures-recues">Candidatures reçues</a>
<a class="nav-link" href="index.php?page=deconnexion">Déconnexion</a>
</aside>
<div class="main">
<header class="topbar"><strong>Espace recrutement</strong><a href="index.php?page=profil">Mon compte</a></header>
<main class="content">
<span class="eyebrow">RECRUTEMENT</span><h1>Candidatures reçues</h1>
<p class="subtitle">Consultez les profils, les CV et suivez les décisions de recrutement.</p>
<?php if ($success): ?><div class="notice"><?= $e($success) ?></div><?php endif; ?>
<?php if ($error): ?><div class="error"><?= $e($error) ?></div><?php endif; ?>
<div class="stats">
<div class="stat"><span>Total</span><strong><?= count($applications) ?></strong></div>
<div class="stat"><span>À traiter</span><strong><?= $counts['En attente']+$counts['En cours d examen'] ?></strong></div>
<div class="stat"><span>Entretiens</span><strong><?= $counts['Entretien'] ?></strong></div>
<div class="stat"><span>Acceptées</span><strong><?= $counts['Acceptée'] ?></strong></div>
</div>
<nav class="filters" aria-label="Filtrer les candidatures">
<a class="filter <?= !in_array($filter,$statuses,true) ? 'active' : '' ?>" href="index.php?page=candidatures-recues">Toutes</a>
<?php foreach ($statuses as $status): ?>
<a class="filter <?= $filter === $status ? 'active' : '' ?>" href="index.php?page=candidatures-recues&amp;statut=<?= rawurlencode($status) ?>"><?= $e($labels[$status]) ?> (<?= $counts[$status] ?>)</a>
<?php endforeach; ?>
</nav>
<?php if (!$visible): ?><section class="card empty"><h2>Aucune candidature</h2><p>Les candidatures correspondant à ce filtre apparaîtront ici.</p></section><?php endif; ?>
<?php foreach ($visible as $a):
$final = in_array($a['statut'],['Acceptée','Refusée'],true);
$class = $a['statut']==='Acceptée'?'good':($a['statut']==='Refusée'?'bad':($a['statut']==='En attente'?'wait':''));
?>
<article class="card">
<div class="head"><div class="identity"><div class="avatar"><?= $e(mb_strtoupper(mb_substr($a['prenom'],0,1).mb_substr($a['nom'],0,1))) ?></div><div>
<h2><?= $e($a['prenom'].' '.$a['nom']) ?></h2>
<p class="meta"><?= $e($a['filiere']) ?> · <?= $e($a['niveau_etude']) ?></p><p class="meta"><?= $e($a['email']) ?></p>
</div></div><span class="status <?= $class ?>"><?= $e($labels[$a['statut']] ?? $a['statut']) ?></span></div>
<div class="offer"><strong><?= $e($a['titre']) ?></strong> · <?= $e($a['type_offre']) ?><p class="meta">Reçue le <?= $e(substr((string)$a['date_candidature'],0,10)) ?></p></div>
<details><summary>Lettre de motivation</summary><p class="letter"><?= $e($a['lettre_motivation']) ?></p></details>
<div class="actions">
<?php if (!empty($a['cv'])): ?><a class="btn secondary" href="index.php?page=candidatures-recues&amp;cv=1&amp;offer=<?= (int)$a['id_offer'] ?>&amp;student=<?= (int)$a['id_student'] ?>">Télécharger le CV</a><?php else: ?><span class="meta">CV non joint</span><?php endif; ?>
<?php if (!$final): ?>
<form class="decisions" method="POST" action="index.php?page=candidatures-recues" onsubmit="return !['Acceptée','Refusée'].includes(this.elements.status.value)||confirm('Confirmer cette décision définitive ?');">
<input type="hidden" name="csrf_token" value="<?= $e($_SESSION['csrf_token']) ?>"><input type="hidden" name="offer" value="<?= (int)$a['id_offer'] ?>"><input type="hidden" name="student" value="<?= (int)$a['id_student'] ?>">
<select name="status" aria-label="Nouveau statut" required>
<option value="">Choisir une décision</option>
<?php foreach (array_slice($statuses,1) as $status): ?>
<option value="<?= $e($status) ?>"><?= $e($labels[$status]) ?></option>
<?php endforeach; ?>
</select><button type="submit" class="btn">Enregistrer</button>
</form>
<?php else: ?><span class="meta">Décision définitive</span><?php endif; ?>
</div></article>
<?php endforeach; ?>
</main></div></body></html>