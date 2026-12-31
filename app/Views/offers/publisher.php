<?php

$e = fn($v) => htmlspecialchars(
    (string) $v,
    ENT_QUOTES,
    'UTF-8'
);

$isPublish = $page === 'publier-offre';

$name = $publisher['nom_entreprise']
    ?: $publisher['prenom'] . ' ' . $publisher['nom'];

$success = $_SESSION['offer_success'] ?? '';
unset($_SESSION['offer_success']);

?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Espace recrutement | InternLink</title>

<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>

:root {
    --navy: #102747;
    --green: #17845f;
    --light: #f4f7fb;
    --white: #ffffff;
    --muted: #718096;
    --border: #e1e7ee;
}

* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: 'Manrope', Arial, sans-serif;
    background: var(--light);
    color: var(--navy);
}

a {
    text-decoration: none;
}

.sidebar {
    position: fixed;
    width: 245px;
    height: 100vh;
    background: var(--navy);
    padding: 32px 18px;
    color: white;
}

.brand {
    display: block;
    color: white;
    font-size: 27px;
    font-weight: 800;
    margin: 0 14px 45px;
}

.brand span {
    color: #65d7aa;
}

.user-box {
    margin: 0 8px 30px;
    padding: 17px;
    border-radius: 12px;
    background: rgba(255,255,255,.08);
}

.avatar {
    width: 45px;
    height: 45px;
    display: grid;
    place-items: center;
    border-radius: 50%;
    background: #d9f5e9;
    color: var(--green);
    font-weight: 800;
    margin-bottom: 12px;
}

.user-box p {
    margin: 5px 0;
    font-weight: 700;
    overflow-wrap: anywhere;
}

.user-box small {
    color: #a8b8ce;
}

.nav-link {
    display: block;
    padding: 15px 17px;
    margin: 6px 0;
    color: #bac7d9;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 600;
}

.nav-link:hover,
.nav-link.active {
    background: #23473f;
    color: white;
}

.main {
    margin-left: 245px;
    min-height: 100vh;
}

.topbar {
    background: white;
    border-bottom: 1px solid var(--border);
    padding: 20px 40px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.topbar a {
    color: var(--green);
    font-size: 13px;
    font-weight: 700;
}

.content {
    max-width: 1150px;
    margin: auto;
    padding: 38px;
}

.eyebrow {
    font-size: 12px;
    font-weight: 800;
    letter-spacing: 2px;
    color: var(--green);
}

h1 {
    font-size: 32px;
    margin: 10px 0;
    letter-spacing: -1px;
}

.subtitle {
    color: var(--muted);
    font-size: 14px;
    margin-bottom: 30px;
}

.card {
    background: white;
    border: 1px solid var(--border);
    border-radius: 16px;
    padding: 30px;
    box-shadow: 0 5px 25px rgba(16,39,71,.04);
    margin-bottom: 22px;
}

.card h2 {
    font-size: 19px;
    margin: 0 0 24px;
}

.form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 23px;
}

.full {
    grid-column: 1 / -1;
}

label {
    display: block;
    margin-bottom: 9px;
    font-size: 13px;
    font-weight: 700;
}

input, select, textarea {
    width: 100%;
    padding: 13px 15px;
    border: 1px solid #dbe2eb;
    border-radius: 8px;
    background: #fcfdff;
    font: inherit;
    font-size: 14px;
    color: var(--navy);
    outline: none;
}

input:focus, select:focus, textarea:focus {
    border-color: var(--green);
    box-shadow: 0 0 0 3px #17845f15;
}

textarea {
    min-height: 160px;
    resize: vertical;
}

.actions {
    display: flex;
    justify-content: flex-end;
    align-items: center;
    gap: 16px;
    border-top: 1px solid var(--border);
    margin-top: 30px;
    padding-top: 23px;
}

.btn {
    display: inline-block;
    border: 0;
    border-radius: 9px;
    color: white;
    background: var(--green);
    padding: 13px 23px;
    font: inherit;
    font-size: 13px;
    font-weight: 800;
    cursor: pointer;
}

.btn:hover {
    background: #106c4c;
}

.cancel {
    color: var(--muted);
    font-size: 13px;
    font-weight: 700;
}

.notice {
    padding: 15px 18px;
    border-radius: 8px;
    background: #e7f6ee;
    color: #176c4d;
    font-size: 13px;
    margin-bottom: 22px;
}

.error {
    padding: 15px;
    background: #fff0f0;
    color: #a92e2e;
    border-radius: 8px;
    margin-bottom: 20px;
}

.stats {
    display: grid;
    grid-template-columns: repeat(3,1fr);
    gap: 18px;
    margin-bottom: 25px;
}

.stat {
    background: white;
    border: 1px solid var(--border);
    border-radius: 13px;
    padding: 20px;
}

.stat span {
    font-size: 12px;
    color: var(--muted);
}

.stat strong {
    display: block;
    font-size: 30px;
    margin-top: 8px;
}

.offer-head {
    display: flex;
    justify-content: space-between;
    gap: 15px;
    align-items: flex-start;
}

.offer-head h2 {
    margin-bottom: 10px;
}

.tag {
    display: inline-block;
    padding: 7px 12px;
    background: #eef3f9;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 700;
}

.pending {
    color: #956412;
    background: #fff3d8;
}

.active-status {
    color: #16825d;
    background: #e4f5eb;
}

.meta {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    margin: 15px 0;
    font-size: 12px;
    color: var(--muted);
}

.description {
    font-size: 14px;
    line-height: 1.8;
    color: #566880;
    overflow-wrap: anywhere;
}

.empty {
    text-align: center;
    padding: 50px 25px;
}

@media(max-width: 760px) {
    .sidebar {
        position: relative;
        width: 100%;
        height: auto;
    }

    .main {
        margin-left: 0;
    }

    .content, .topbar {
        padding: 20px;
    }

    .form-grid, .stats {
        grid-template-columns: 1fr;
    }

    .brand {
        margin-bottom: 15px;
    }
}

</style>
</head>

<body>

<aside class="sidebar">

    <a href="index.php" class="brand">
        Intern<span>Link</span>
    </a>

    <div class="user-box">

        <div class="avatar">
            <?= $e(mb_strtoupper(mb_substr($name, 0, 2))) ?>
        </div>

        <p><?= $e($name) ?></p>

        <small>
            <?= (int) $publisher['id_role'] === 2
                ? 'Espace entreprise'
                : 'Espace lauréat' ?>
        </small>

    </div>

    <a href="index.php" class="nav-link">
        Accueil
    </a>

    <a href="index.php?page=profil" class="nav-link">
        Mon profil
    </a>

    <a href="index.php?page=publier-offre"
       class="nav-link <?= $isPublish ? 'active' : '' ?>">
        Publier une offre
    </a>

    <a href="index.php?page=mes-offres"
       class="nav-link <?= !$isPublish ? 'active' : '' ?>">
        Mes offres
    </a>

    <?php if ((int)$publisher['id_role'] === 2): ?>
    <a href="index.php?page=candidatures-recues" class="nav-link">Candidatures reçues</a>
<?php endif; ?>

    <a href="index.php?page=deconnexion"
       class="nav-link">
        Déconnexion
    </a>

</aside>

<div class="main">

    <header class="topbar">
        <strong>Espace recrutement</strong>
        <a href="index.php?page=profil">Mon compte</a>
    </header>

    <main class="content">

        <?php if (!empty($_SESSION['offer_error'])): ?>
            <div class="error">
                <?= $e($_SESSION['offer_error']) ?>
            </div>
            <?php unset($_SESSION['offer_error']); ?>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="notice">
                <?= $e($success) ?>
            </div>
        <?php endif; ?>

        <?php if ($isPublish): ?>

            <span class="eyebrow">RECRUTEMENT</span>

            <h1><?= $editing ? 'Modifier une offre' : 'Publier une offre' ?></h1>

            <p class="subtitle">
                Présentez votre opportunité aux futurs talents.
            </p>

            <?php foreach ($errors as $error): ?>
                <div class="error">
                    <?= $e($error) ?>
                </div>
            <?php endforeach; ?>

            <form method="POST"
                  action="index.php?page=publier-offre<?= $editing ? '&amp;edit=' . (int) $editing['id_offer'] : '' ?>">

                <input type="hidden"
                       name="csrf_token"
                       value="<?= $e($_SESSION['csrf_token']) ?>">

                <section class="card">

                    <h2>Informations de l'offre</h2>

                    <div class="form-grid">

                        <div class="full">
                            <label>Intitulé du poste *</label>

                            <input name="titre"
                                   maxlength="200"
                                   required
                                   placeholder="Ex : Stage en développement web"
                                   value="<?= $e($data['titre'] ?? '') ?>">
                        </div>

                        <div>
                            <label>Type d'offre *</label>

                            <select name="type_offre" required>
                                <?php foreach (['Stage', 'Emploi'] as $type): ?>

                                    <option value="<?= $e($type) ?>"
                                        <?= ($data['type_offre'] ?? '') === $type
                                            ? 'selected' : '' ?>>

                                        <?= $e($type) ?>
                                    </option>

                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div>
                            <label>Domaine *</label>

                            <input name="domaine"
                                   maxlength="100"
                                   required
                                   placeholder="Informatique, finance..."
                                   value="<?= $e($data['domaine'] ?? '') ?>">
                        </div>

                        <div>
                            <label>Localisation *</label>

                            <input name="lieu"
                                   maxlength="150"
                                   required
                                   placeholder="Casablanca"
                                   value="<?= $e($data['lieu'] ?? '') ?>">
                        </div>

                        <div>
                            <label>Mode de travail *</label>

                            <select name="mode_travail" required>

                                <?php foreach (
                                    ['Présentiel', 'À distance', 'Hybride']
                                    as $mode
                                ): ?>

                                    <option value="<?= $e($mode) ?>"
                                        <?= ($data['mode_travail'] ?? '') === $mode
                                            ? 'selected' : '' ?>>

                                        <?= $e($mode) ?>

                                    </option>

                                <?php endforeach; ?>

                            </select>
                        </div>

                        <div>
                            <label>Nombre de postes *</label>

                            <input type="number"
                                   name="nombre_postes"
                                   min="1"
                                   max="10000"
                                   required
                                   value="<?= $e($data['nombre_postes'] ?? 1) ?>">
                        </div>

                        <div>
                            <label>Date limite de candidature</label>

                            <input type="date"
                                   name="date_limite"
                                   min="<?= date('Y-m-d') ?>"
                                   value="<?= $e($data['date_limite'] ?? '') ?>">
                        </div>

                        <div class="full">

                            <label>Description et missions *</label>

                            <textarea name="description"
                                      required
                                      placeholder="Décrivez les missions, le profil recherché et les compétences souhaitées..."><?= $e($data['description'] ?? '') ?></textarea>

                        </div>

                    </div>

                    <div class="actions">

                        <a class="cancel"
                           href="index.php?page=mes-offres">
                            Annuler
                        </a>

                        <button class="btn" type="submit">
                            <?= $editing ? 'Enregistrer les modifications' : "Soumettre l'offre" ?>
                        </button>

                    </div>

                </section>

            </form>

        <?php else: ?>

            <span class="eyebrow">RECRUTEMENT</span>

            <h1>Mes offres</h1>

            <p class="subtitle">
                Retrouvez vos offres et suivez leur statut.
            </p>

            <div class="stats">

                <div class="stat">
                    <span>Total des offres</span>
                    <strong><?= count($offres) ?></strong>
                </div>

                <div class="stat">
                    <span>Offres actives</span>

                    <strong>
                        <?= count(array_filter(
                            $offres,
                            fn($o) => $o['statut'] === 'Active'
                        )) ?>
                    </strong>
                </div>

                <div class="stat">
                    <span>En attente de validation</span>

                    <strong>
                        <?= count(array_filter(
                            $offres,
                            fn($o) => $o['statut'] === 'En attente'
                        )) ?>
                    </strong>
                </div>

            </div>

            <p>
                <a class="btn"
                   href="index.php?page=publier-offre">
                    + Nouvelle offre
                </a>
            </p>

            <?php if (!$offres): ?>

                <section class="card empty">
                    <h2>Aucune offre publiée</h2>
                    <p class="subtitle">
                        Créez votre première offre de stage ou d'emploi.
                    </p>
                    <a class="btn"
                       href="index.php?page=publier-offre">
                        Publier une offre
                    </a>
                </section>

            <?php endif; ?>

            <?php foreach ($offres as $offre): ?>

                <section class="card">

                    <div class="offer-head">

                        <div>
                            <h2><?= $e($offre['titre']) ?></h2>

                            <span class="tag">
                                <?= $e($offre['type_offre']) ?>
                            </span>
                        </div>

                        <span class="tag <?= $offre['statut'] === 'Active'
                            ? 'active-status'
                            : ($offre['statut'] === 'En attente'
                                ? 'pending' : '') ?>">

                            <?= $e($offre['statut']) ?>

                        </span>

                    </div>

                    <div class="meta">

                        <span><?= $e($offre['domaine']) ?></span>

                        <span><?= $e($offre['lieu']) ?></span>

                        <span><?= $e($offre['mode_travail']) ?></span>

                        <span>
                            <?= $e($offre['nombre_postes']) ?> poste(s)
                        </span>

                    </div>

                    <p class="description">
                        <?= nl2br($e($offre['description'])) ?>
                    </p>

                    <div class="actions">

                        <a class="btn"
                           href="index.php?page=publier-offre&amp;edit=<?= (int) $offre['id_offer'] ?>">
                            Modifier
                        </a>

                        <form method="POST"
                              action="index.php?page=mes-offres"
                              onsubmit="return confirm('Voulez-vous vraiment supprimer cette offre ?');">

                            <input type="hidden"
                                   name="csrf_token"
                                   value="<?= $e($_SESSION['csrf_token']) ?>">

                            <input type="hidden"
                                   name="action"
                                   value="delete">

                            <input type="hidden"
                                   name="id_offer"
                                   value="<?= (int) $offre['id_offer'] ?>">

                            <button type="submit"
                                    class="btn"
                                    style="background:#b83c3c">
                                Supprimer
                            </button>

                        </form>

                    </div>

                </section>

            <?php endforeach; ?>

        <?php endif; ?>

    </main>
</div>

</body>
</html>