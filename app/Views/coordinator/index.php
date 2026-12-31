<?php
$e = fn($v) => htmlspecialchars((string)($v ?? ''),ENT_QUOTES,'UTF-8');
$success = $_SESSION['coord_success'] ?? '';
$error = $_SESSION['coord_error'] ?? '';
unset($_SESSION['coord_success'],$_SESSION['coord_error']);
?>
<!DOCTYPE html>
<html lang="fr"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Espace coordinateur | InternLink</title>
<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
:root{--navy:#102747;--green:#17845f;--muted:#718096;--border:#e1e7ee;--light:#f4f7fb}
*{box-sizing:border-box}body{margin:0;background:var(--light);color:var(--navy);font-family:Manrope,Arial,sans-serif}
a{text-decoration:none;color:inherit}.sidebar{position:fixed;inset:0 auto 0 0;width:245px;background:var(--navy);color:white;padding:32px 18px}
.brand{display:block;font-weight:800;font-size:27px;margin:0 14px 45px}.brand span{color:#65d7aa}
.user-box{margin:0 8px 25px;background:#ffffff12;padding:17px;border-radius:12px;overflow-wrap:anywhere}.user-box small{color:#b6c2d4}
.avatar{display:grid;place-items:center;width:44px;height:44px;border-radius:50%;background:#d9f5e9;color:var(--green);font-weight:800;margin-bottom:12px}
.nav-link{display:block;padding:14px 16px;margin:5px 0;border-radius:8px;font-size:14px;color:#bac7d9;font-weight:600}.nav-link:hover,.nav-link.active{background:#23473f;color:white}
.main{margin-left:245px;min-height:100vh}.topbar{padding:20px 38px;background:white;border-bottom:1px solid var(--border);display:flex;justify-content:space-between;align-items:center}
.topbar a{font-size:13px;color:var(--green);font-weight:700}.content{max-width:1200px;margin:auto;padding:36px}.eyebrow{font-size:12px;font-weight:800;letter-spacing:2px;color:var(--green)}
h1{font-size:32px;letter-spacing:-1px;margin:8px 0}h2{font-size:18px;margin:0}.subtitle{color:var(--muted);font-size:14px;margin-bottom:26px}
.stats{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px;margin-bottom:24px}.stat{border:1px solid var(--border);border-radius:13px;background:white;padding:17px}
.stat span{font-size:12px;color:var(--muted)}.stat strong{display:block;font-size:29px;margin-top:6px}.filters{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:20px}
.filter{border:1px solid var(--border);padding:9px 13px;border-radius:7px;font-size:12px;background:white}.filter.active{background:var(--navy);color:white}
.card{background:white;border:1px solid var(--border);border-radius:15px;padding:24px;margin-bottom:16px;box-shadow:0 5px 22px #10274707}
.head{display:flex;justify-content:space-between;gap:12px;align-items:start}.meta{display:flex;gap:14px;flex-wrap:wrap;color:var(--muted);font-size:12px;margin:12px 0}
.status{border-radius:20px;padding:7px 12px;background:#edf2f7;font-size:11px;font-weight:800;white-space:nowrap}.status.good{background:#e4f5eb;color:#16825d}.status.wait{background:#fff3d8;color:#956412}.status.bad{background:#fee9e9;color:#a92e2e}
details{margin-top:15px}summary{cursor:pointer;color:var(--green);font-weight:700;font-size:13px}.description{font-size:13px;line-height:1.7;white-space:pre-wrap;overflow-wrap:anywhere;color:#485b70}
.actions{border-top:1px solid var(--border);padding-top:15px;margin-top:18px;display:flex;gap:10px;justify-content:flex-end;flex-wrap:wrap}
.btn{display:inline-block;border:0;border-radius:8px;background:var(--green);color:white;cursor:pointer;font:inherit;font-size:12px;font-weight:800;padding:12px 15px}
.btn.reject{color:#a92e2e;background:#fff1f1;border:1px solid #f5cccc}.btn:hover{filter:brightness(.93)}
.notice,.error{padding:14px 18px;margin-bottom:18px;border-radius:9px;font-size:13px;background:#e7f6ee;color:#176c4d}.error{background:#fff0f0;color:#a92e2e}
.empty{text-align:center;padding:45px 20px}.empty p{color:var(--muted)}
@media(max-width:850px){.sidebar{position:relative;width:100%;padding:18px}.brand{margin-bottom:15px}.main{margin:0}.content,.topbar{padding:20px}.stats{grid-template-columns:repeat(2,minmax(0,1fr))}.head{flex-wrap:wrap}}
</style></head><body>
<aside class="sidebar"><a href="index.php" class="brand">Intern<span>Link</span></a>
<div class="user-box"><div class="avatar"><?= $e(mb_strtoupper(mb_substr($coordinator['prenom'],0,1).mb_substr($coordinator['nom'],0,1))) ?></div><strong><?= $e($coordinator['prenom'].' '.$coordinator['nom']) ?></strong><p><small>Espace coordinateur</small></p></div>
<a class="nav-link active" href="index.php?page=coordinateur">Validation des offres</a>
<a class="nav-link" href="index.php?page=coordinateur&amp;filtre=toutes">Toutes les offres</a>
<a class="nav-link" href="index.php">Accueil</a>
<a class="nav-link" href="index.php?page=deconnexion">Déconnexion</a></aside>
<div class="main"><header class="topbar"><strong>Coordination pédagogique</strong><a href="index.php?page=deconnexion">Déconnexion</a></header>
<main class="content"><span class="eyebrow">COORDINATION</span><h1>Validation des offres</h1><p class="subtitle">Vérifiez les offres des entreprises et des lauréats avant leur diffusion.</p>
<?php if ($success): ?><div class="notice"><?= $e($success) ?></div><?php endif; ?>
<?php if ($error): ?><div class="error"><?= $e($error) ?></div><?php endif; ?>
<div class="stats"><div class="stat"><span>Offres à valider</span><strong><?= $pending ?></strong></div><div class="stat"><span>Offres actives</span><strong><?= $active ?></strong></div><div class="stat"><span>Offres refusées</span><strong><?= $rejected ?></strong></div><div class="stat"><span>Candidatures reçues</span><strong><?= $totalApplications ?></strong></div></div>
<nav class="filters"><?php foreach (['attente'=>'En attente','actives'=>'Actives','refusees'=>'Refusées','toutes'=>'Toutes'] as $value=>$label): ?>
<a class="filter <?= $filter===$value?'active':'' ?>" href="index.php?page=coordinateur&amp;filtre=<?= $value ?>"><?= $e($label) ?></a><?php endforeach; ?></nav>
<?php if (!$visible): ?><section class="card empty"><h2>Aucune offre à afficher</h2><p>Les offres correspondant à ce filtre apparaîtront ici.</p></section><?php endif; ?>
<?php foreach ($visible as $o):
$class = $o['statut']==='Active'?'good':($o['statut']==='En attente'?'wait':(preg_match('/^(refus|rejet)/i',$o['statut'])?'bad':''));
?>
<article class="card"><div class="head"><div><h2><?= $e($o['titre']) ?></h2><p class="meta"><?= $e($o['nom_entreprise'] ?: ($o['prenom'].' '.$o['nom'])) ?> · <?= $e($o['source_type']) ?></p></div><span class="status <?= $class ?>"><?= $e($o['statut']) ?></span></div>
<div class="meta"><span><?= $e($o['type_offre']) ?></span><span><?= $e($o['domaine']) ?></span><span><?= $e($o['lieu']) ?></span><span><?= $e($o['mode_travail']) ?></span><span><?= (int)$o['nombre_postes'] ?> poste(s)</span><span><?= (int)$o['total_candidatures'] ?> candidature(s)</span></div>
<p class="meta">Soumise le <?= $e(substr((string)$o['date_publication'],0,10)) ?><?php if ($o['date_limite']): ?> · Date limite : <?= $e($o['date_limite']) ?><?php endif; ?></p>
<details><summary>Consulter les missions et la description</summary><p class="description"><?= $e($o['description']) ?></p></details>
<?php if ($o['statut']==='En attente'): ?>
<form method="POST" action="index.php?page=coordinateur" class="actions" onsubmit="return confirm('Confirmer cette décision ?');">
<input type="hidden" name="csrf_token" value="<?= $e($_SESSION['csrf_token']) ?>"><input type="hidden" name="id_offer" value="<?= (int)$o['id_offer'] ?>">
<button type="submit" name="decision" value="reject" class="btn reject">Refuser</button><button type="submit" name="decision" value="approve" class="btn">Valider et publier</button>
</form><?php endif; ?></article><?php endforeach; ?>
</main></div></body></html>