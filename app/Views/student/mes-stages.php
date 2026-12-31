<?php

function escapeStage($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function stageStatusClass($statut): string
{
    return match ($statut) {
        'En cours', 'Validé', 'Accepté' => 'st-success',
        'Terminé' => 'st-completed',
        'En attente' => 'st-pending',
        'Annulé', 'Refusé' => 'st-danger',
        default => 'st-neutral'
    };
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes stages - InternLink</title>

    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/student.css">
    <link rel="stylesheet" href="css/stages.css">
</head>

<body>

<div class="sd-layout">

    <aside class="sd-sidebar">

        <a href="index.php" class="sd-brand">InternLink</a>

        <div class="sd-profile">
            <strong>
                <?= escapeStage($_SESSION['prenom'] ?? '') ?>
                <?= escapeStage($_SESSION['nom'] ?? '') ?>
            </strong>
            <p>Espace étudiant</p>
        </div>

        <nav class="sd-nav">
            <a href="index.php?page=espace-etudiant">
                Tableau de bord
            </a>

            <span class="sd-disabled">Mon profil</span>

            <a href="index.php?page=offres">
                Offres disponibles
            </a>

            <a href="index.php?page=mes-candidatures">
                Mes candidatures
            </a>

            <a href="index.php?page=mes-stages" class="sd-active">
                Mes stages
            </a>

            <a href="index.php">Page d'accueil</a>

            <a href="index.php?page=deconnexion">
                Déconnexion
            </a>
        </nav>

    </aside>

    <main class="sd-main">

        <section class="st-header">
            <span class="st-label">ESPACE ÉTUDIANT</span>

            <h1>Mes stages</h1>

            <p>
                Consultez vos stages, suivez votre progression
                et retrouvez vos rapports de stage.
            </p>
        </section>

        
<?php if (!empty($reportSuccess)): ?>
    <div class="st-alert st-alert-success" role="status">
        &#10003; <?= escapeStage($reportSuccess) ?>
    </div>
<?php endif; ?>

<?php if (!empty($reportError)): ?>
    <div class="st-alert st-alert-error" role="alert">
        &#9888; <?= escapeStage($reportError) ?>
    </div>
<?php endif; ?>

<div class="st-summary">

            <div class="st-stat">
                <span>Total des stages</span>
                <strong><?= count($stages) ?></strong>
            </div>

            <div class="st-stat">
                <span>Stages en cours</span>
                <strong>
                    <?= count(array_filter(
                        $stages,
                        fn($s) => $s['statut'] === 'En cours'
                    )) ?>
                </strong>
            </div>

            <div class="st-stat">
                <span>Rapports déposés</span>
                <strong><?= count($rapports) ?></strong>
            </div>

        </div>

        <?php if (empty($stages)): ?>

            <div class="st-empty">
                <h2>Aucun stage pour le moment</h2>

                <p>
                    Vos stages apparaîtront ici lorsqu'ils
                    seront enregistrés sur InternLink.
                </p>

                <a href="index.php?page=offres" class="st-button">
                    Consulter les offres
                </a>
            </div>

        <?php else: ?>

            <?php foreach ($stages as $stage): ?>
                <?php
$debut = new DateTimeImmutable($stage['date_debut']);
$fin = new DateTimeImmutable($stage['date_fin']);
$aujourdhui = new DateTimeImmutable('today');

$dureeTotale = max(1, (int) $debut->diff($fin)->days);

$joursEcoules = (int) $debut
    ->diff($aujourdhui)->format('%r%a');

$progression = $aujourdhui >= $fin
    ? 100
    : max(0, min(100, (int) round(
        ($joursEcoules / $dureeTotale) * 100
    )));

$joursRestants = max(
    0,
    (int) $aujourdhui->diff($fin)->format('%r%a')
);
?>

                <article class="st-card">

                    <div class="st-card-header">

                        <div>
                            <h2><?= escapeStage($stage['titre']) ?></h2>

                            <p>
                                <?= escapeStage(
                                    $stage['nom_entreprise']
                                    ?? 'Offre proposée par un lauréat'
                                ) ?>
                            </p>
                        </div>
<span class="st-status <?= stageStatusClass($stage['statut']) ?>">
    <?= escapeStage($stage['statut']) ?>
</span>

                    </div>
                    <div class="st-progress">

    <div class="st-progress-header">
        <strong>Progression du stage</strong>
        <span><?= $progression ?> %</span>
    </div>

    <div class="st-progress-track"
         role="progressbar"
         aria-label="Progression selon les dates du stage"
         aria-valuenow="<?= $progression ?>"
         aria-valuemin="0"
         aria-valuemax="100">

        <div class="st-progress-fill"
             style="width: <?= $progression ?>%">
        </div>

    </div>

    <div class="st-progress-footer">
        <span>
            Début : <?= $debut->format('d/m/Y') ?>
        </span>

        <strong><?= $joursRestants ?> jours restants</strong>

        <span>
            Fin : <?= $fin->format('d/m/Y') ?>
        </span>
    </div>

</div>

                    <div class="st-details">

                        <div>
                            <span>Domaine</span>
                            <strong><?= escapeStage($stage['domaine']) ?></strong>
                        </div>

                        <div>
                            <span>Lieu</span>
                            <strong><?= escapeStage($stage['lieu']) ?></strong>
                        </div>

                        <div>
                            <span>Mode de travail</span>
                            <strong><?= escapeStage($stage['mode_travail']) ?></strong>
                        </div>

                        <div>
                            <span>Date de début</span>
                            <strong><?= escapeStage($stage['date_debut']) ?></strong>
                        </div>

                        <div>
                            <span>Date de fin</span>
                            <strong><?= escapeStage($stage['date_fin']) ?></strong>
                        </div>

                        <div>
                            <span>Coordinateur</span>
                            <strong>
                                <?= escapeStage(
                                    trim(
                                        ($stage['coordinateur_prenom'] ?? '')
                                        . ' ' .
                                        ($stage['coordinateur_nom'] ?? '')
                                    ) ?: 'Non attribué'
                                    
                                ) ?>
                            </strong>
                        </div>

                    </div>

                    <?php if (!empty($stage['commentaire'])): ?>

                        <div class="st-comment">
                            <strong>Commentaire du coordinateur</strong>
                            <p><?= escapeStage($stage['commentaire']) ?></p>
                        </div>

                    <?php endif; ?>

                    <section class="st-reports">

                        <h3>Rapports de stage</h3>

<div class="st-upload">

    <div class="st-upload-header">
        <div class="st-upload-icon">&#128196;</div>

        <div>
            <h4>Deposer un rapport de stage</h4>
            <p>Transmettez votre rapport a votre coordinateur.</p>
        </div>
    </div>

    <form action="index.php?page=deposer-rapport"
          method="POST"
          enctype="multipart/form-data"
          class="st-upload-form">

        <input type="hidden"
               name="csrf_token"
               value="<?= escapeStage($csrfToken) ?>">

        <input type="hidden"
               name="id_internship"
               value="<?= (int) $stage['id_internship'] ?>">

        <label for="titre-<?= (int) $stage['id_internship'] ?>">
            Titre du rapport
        </label>

        <input type="text"
               id="titre-<?= (int) $stage['id_internship'] ?>"
               name="titre"
               placeholder="Ex. Rapport de stage Data Science"
               maxlength="200"
               required>

        <label for="rapport-<?= (int) $stage['id_internship'] ?>">
            Rapport de stage
        </label>

        <div class="st-upload-zone">

            <div class="st-upload-symbol">&#8682;</div>

            <strong>Selectionner un fichier PDF</strong>

            <p>Format PDF uniquement - 5 Mo maximum</p>

            <input type="file"
                   id="rapport-<?= (int) $stage['id_internship'] ?>"
                   name="rapport"
                   accept=".pdf,application/pdf"
                   required>

        </div>

        <button type="submit" class="st-upload-button">
            Deposer mon rapport
        </button>

        <p class="st-upload-security">
            &#128274; Votre document est stocke de maniere privee.
        </p>

    </form>

</div>


                        <?php
                        $listeRapports =
                            $rapportsParStage[$stage['id_internship']] ?? [];
                        ?>

                        <?php if (empty($listeRapports)): ?>

                            <p>Aucun rapport déposé.</p>

                        <?php else: ?>

                            <?php foreach ($listeRapports as $rapport): ?>

                                <div class="st-report">

                                    <strong>
                                        <?= escapeStage($rapport['titre']) ?>
                                    </strong>

                                    <p>
                                        Date de dépôt :
                                        <?= escapeStage($rapport['date_depot']) ?>
                                    </p>

                                    <span class="st-status <?= stageStatusClass($stage['statut']) ?>">
    <?= escapeStage($stage['statut']) ?>
</span>

                                    <?php if (!empty($rapport['commentaire'])): ?>

                                        <p>
                                            Commentaire :
                                            <?= escapeStage($rapport['commentaire']) ?>
                                        </p>

                                    <?php endif; ?>

                                </div>

                            <?php endforeach; ?>

                        <?php endif; ?>

                    </section>

                </article>

            <?php endforeach; ?>

        <?php endif; ?>

    </main>

</div>

</body>
</html>