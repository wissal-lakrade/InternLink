<?php
function escapeOffer($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Offres de stage et emploi - InternLink</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/offres.css">
</head>
<body>

<header class="of-header">
    <a href="index.php" class="of-brand">InternLink</a>

    <nav>
        <a href="index.php">Accueil</a>
        <a href="index.php?page=offres">Offres</a>
        <?php if ((int) ($_SESSION['id_role'] ?? 0) === 1): ?>

    <a href="index.php?page=mes-candidatures">
        Mes candidatures
    </a>

<?php endif; ?>

        <?php if (isset($_SESSION['id_user'])): ?>
            <a href="index.php?page=deconnexion">Déconnexion</a>
        <?php else: ?>
            <a href="index.php?page=connexion">Se connecter</a>
        <?php endif; ?>
    </nav>
</header>

<section class="of-hero">
    <span class="of-eyebrow">VOTRE AVENIR COMMENCE ICI</span>
    <h1>Trouvez votre prochaine opportunité</h1>
    <p>Découvrez les offres de stage et d'emploi adaptées à votre parcours.</p>
</section>

<main class="of-container">
    <?php if (isset($_SESSION['application_success'])): ?>

    <div class="of-alert of-alert-success">
        <?= escapeOffer($_SESSION['application_success']) ?>
    </div>

    <?php unset($_SESSION['application_success']); ?>

<?php endif; ?>

<?php if (isset($_SESSION['application_error'])): ?>

    <div class="of-alert of-alert-error">
        <?= escapeOffer($_SESSION['application_error']) ?>
    </div>

    <?php unset($_SESSION['application_error']); ?>

<?php endif; ?>
    <form method="GET" action="index.php" class="of-search">

    <input type="hidden" name="page" value="offres">

    <h2>Rechercher une opportunité</h2>

    <div class="of-search-main">
        <input
            type="search"
            name="recherche"
            placeholder="Rechercher un stage, un emploi, une entreprise..."
            aria-label="Rechercher une offre"
            value="<?= escapeOffer($filters['recherche']) ?>"
        >
    </div>

    <div class="of-filters">

        <div class="of-field">
            <label>Type d'offre</label>

            <select name="type">
                <option value="">Tous les types</option>

                <?php foreach (['Stage', 'Emploi'] as $type): ?>
                    <option value="<?= escapeOffer($type) ?>"
                        <?= $filters['type'] === $type ? 'selected' : '' ?>>
                        <?= escapeOffer($type) ?>
                    </option>
                <?php endforeach; ?>

            </select>
        </div>

        <div class="of-field">
            <label>Domaine</label>

            <select name="domaine">
                <option value="">Tous les domaines</option>

                <?php foreach ($domaines as $domaine): ?>
                    <option value="<?= escapeOffer($domaine) ?>"
                        <?= $filters['domaine'] === $domaine ? 'selected' : '' ?>>
                        <?= escapeOffer($domaine) ?>
                    </option>
                <?php endforeach; ?>

            </select>
        </div>

        <div class="of-field">
            <label>Ville</label>

            <select name="ville">
                <option value="">Toutes les villes</option>

                <?php foreach ($villes as $ville): ?>
                    <option value="<?= escapeOffer($ville) ?>"
                        <?= $filters['ville'] === $ville ? 'selected' : '' ?>>
                        <?= escapeOffer($ville) ?>
                    </option>
                <?php endforeach; ?>

            </select>
        </div>

        <div class="of-field">
            <label>Mode de travail</label>

            <select name="mode">
                <option value="">Tous les modes</option>

                <?php foreach ($modes as $mode): ?>
                    <option value="<?= escapeOffer($mode) ?>"
                        <?= $filters['mode'] === $mode ? 'selected' : '' ?>>
                        <?= escapeOffer($mode) ?>
                    </option>
                <?php endforeach; ?>

            </select>
        </div>

    </div>

    <div class="of-search-actions">

        <button type="submit" class="of-search-btn">
            Rechercher
        </button>

        <a href="index.php?page=offres" class="of-reset">
            Réinitialiser les filtres
        </a>

    </div>

</form>

    <div class="of-heading">
        <h2>Opportunités disponibles</h2>
        <span><?= count($offres) ?> offre(s)</span>
    </div>

    <?php if (empty($offres)): ?>

        <div class="of-empty">
            <h3>Aucune offre disponible</h3>
            <p>Revenez prochainement pour découvrir de nouvelles opportunités.</p>
        </div>

    <?php else: ?>

        <div class="of-grid">

            <?php foreach ($offres as $offre): ?>

                <article class="of-card">

                    <div class="of-card-top">
                        <span class="of-type">
                            <?= escapeOffer($offre['type_offre']) ?>
                        </span>

                        <span class="of-available">
                            <?= escapeOffer($offre['places_disponibles']) ?>
                            place(s)
                        </span>
                    </div>

                    <h3><?= escapeOffer($offre['titre']) ?></h3>

                    <p class="of-company">
                        <?= escapeOffer(
                            $offre['nom_entreprise']
                            ?? ($offre['auteur_prenom'] . ' ' . $offre['auteur_nom'])
                        ) ?>
                    </p>

                    <div class="of-tags">
                        <span><?= escapeOffer($offre['domaine']) ?></span>
                        <span><?= escapeOffer($offre['lieu']) ?></span>
                        <span><?= escapeOffer($offre['mode_travail']) ?></span>
                    </div>

                    <p class="of-description">
                        <?= escapeOffer($offre['description']) ?>
                    </p>

                    <div class="of-footer">
                        <small>
                            Date limite :
                            <?= escapeOffer($offre['date_limite'] ?? 'Non précisée') ?>
                        </small>

                        <?php if (in_array((int) $offre['id_offer'], $appliedOfferIds, true)): ?>

    <span class="of-applied">
        &#10003; Déjà postulé
    </span>

<?php elseif ((int) ($_SESSION['id_role'] ?? 0) === 1): ?>
    <button
        type="button"
        class="of-apply"
        onclick="document.getElementById('candidature-<?= (int) $offre['id_offer'] ?>').showModal()"
    >
        Postuler
    </button>

    <dialog
        class="of-modal"
        id="candidature-<?= (int) $offre['id_offer'] ?>"
    >

        <div class="of-modal-header">
            <h2>Envoyer ma candidature</h2>

            <button
                type="button"
                class="of-close"
                aria-label="Fermer"
                onclick="this.closest('dialog').close()"
            >
                &times;
            </button>
        </div>

        <p class="of-modal-title">
            <?= escapeOffer($offre['titre']) ?>
        </p>

        <form method="POST"
      action="index.php?page=postuler"
      enctype="multipart/form-data">

            <input
                type="hidden"
                name="id_offer"
                value="<?= (int) $offre['id_offer'] ?>"
            >

            <input
                type="hidden"
                name="csrf_token"
                value="<?= escapeOffer($_SESSION['csrf_token']) ?>"
            >

            <label for="lettre-<?= (int) $offre['id_offer'] ?>">
                Lettre de motivation
            </label>

            <textarea
                id="lettre-<?= (int) $offre['id_offer'] ?>"
                name="lettre_motivation"
                rows="7"
                placeholder="Expliquez pourquoi cette offre vous intéresse..."
                required
            ></textarea>
            <div class="of-cv-field">

    <label for="cv-<?= (int) $offre['id_offer'] ?>">
        Curriculum vitae (CV)
    </label>

    <input
        type="file"
        id="cv-<?= (int) $offre['id_offer'] ?>"
        name="cv"
        accept=".pdf,application/pdf"
        required
    >

    <small>Format PDF uniquement - Maximum 5 Mo</small>

</div>

            <div class="of-modal-actions">

                <button
                    type="button"
                    class="of-cancel"
                    onclick="this.closest('dialog').close()"
                >
                    Annuler
                </button>

                <button type="submit" class="of-apply">
                    Envoyer ma candidature
                </button>

            </div>

        </form>

    </dialog>

<?php elseif (!isset($_SESSION['id_user'])): ?>

    <a href="index.php?page=connexion" class="of-apply">
        Se connecter pour postuler
    </a>

<?php endif; ?>
                    </div>

                </article>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

</main>

<footer class="of-bottom">
    InternLink - Construisons votre avenir professionnel.
</footer>

</body>
</html>