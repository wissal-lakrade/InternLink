<?php

function escapeApplication($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$statusClasses = [
    'En attente' => 'mc-pending',
    'En cours d examen' => 'mc-review',
    'Entretien' => 'mc-interview',
    'Acceptée' => 'mc-accepted',
    'Refusée' => 'mc-refused'
];

$indicateurs = [
    ['Total', $stats['total'], 'mc-total'],
    ['En attente', $stats['en_attente'], 'mc-pending'],
    ["En cours d'examen", $stats['en_examen'], 'mc-review'],
    ['Entretiens', $stats['entretien'], 'mc-interview'],
    ['Acceptées', $stats['acceptees'], 'mc-accepted'],
    ['Refusées', $stats['refusees'], 'mc-refused']
];

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mes candidatures - InternLink</title>

    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/offres.css">
    <link rel="stylesheet" href="css/candidatures.css">
</head>
<body>

<header class="of-header">
    <a href="index.php" class="of-brand">InternLink</a>

    <nav>
        <a href="index.php">Accueil</a>
        <a href="index.php?page=offres">Offres</a>
        <a href="index.php?page=mes-candidatures">Mes candidatures</a>
        <a href="index.php?page=deconnexion">Déconnexion</a>
    </nav>
</header>

<section class="mc-hero">
    <span>MON ESPACE PROFESSIONNEL</span>

    <h1>Mes candidatures</h1>

    <p>
        Bonjour <?= escapeApplication($_SESSION['prenom'] ?? '') ?>,
        suivez l'évolution de vos candidatures en temps réel.
    </p>
</section>

<main class="mc-container">

    <div class="mc-stats">

        <?php foreach ($indicateurs as $indicateur): ?>

            <div class="mc-stat <?= escapeApplication($indicateur[2]) ?>">
                <span><?= escapeApplication($indicateur[0]) ?></span>
                <strong><?= (int) $indicateur[1] ?></strong>
            </div>

        <?php endforeach; ?>

    </div>

    <section class="mc-panel">

        <div class="mc-heading">

            <div>
                <h2>Historique de mes candidatures</h2>
                <p>Retrouvez toutes vos demandes et leur statut.</p>
            </div>

            <a href="index.php?page=offres" class="mc-btn">
                Découvrir les offres
            </a>

        </div>

        <?php if (empty($candidatures)): ?>

            <div class="mc-empty">
                <h3>Aucune candidature pour le moment</h3>
                <p>Explorez les offres et trouvez votre prochaine opportunité.</p>
            </div>

        <?php else: ?>

            <div class="mc-table-wrapper">

                <table class="mc-table">

                    <thead>
                        <tr>
                            <th>Offre</th>
                            <th>Entreprise / Auteur</th>
                            <th>Ville</th>
                            <th>Date de candidature</th>
                            <th>CV</th>
                            <th>Statut</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($candidatures as $candidature): ?>

                            <tr>

                                <td>
                                    <strong>
                                        <?= escapeApplication($candidature['titre']) ?>
                                    </strong>

                                    <small>
                                        <?= escapeApplication($candidature['type_offre']) ?>
                                    </small>
                                </td>

                                <td>
                                    <?= escapeApplication(
                                        $candidature['nom_entreprise']
                                        ?? ($candidature['auteur_prenom'] . ' ' .
                                            $candidature['auteur_nom'])
                                    ) ?>
                                </td>

                                <td>
                                    <?= escapeApplication($candidature['lieu']) ?>
                                </td>

                                <td>
                                    <?= escapeApplication(
                                        date(
                                            'd/m/Y',
                                            strtotime($candidature['date_candidature'])
                                        )
                                    ) ?>
                                </td>

                                <td>
                                    <?= !empty($candidature['cv'])
                                        ? 'CV joint'
                                        : 'Non fourni' ?>
                                </td>

                                <td>
                                    <span class="mc-status <?= escapeApplication(
                                        $statusClasses[$candidature['statut']] ?? ''
                                    ) ?>">
                                        <?= escapeApplication(
                                            $candidature['statut'] === 'En cours d examen'
                                            ? "En cours d'examen"
                                            : $candidature['statut']
                                        ) ?>
                                    </span>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        <?php endif; ?>

    </section>

</main>

<footer class="of-bottom">
    InternLink - Construisons votre avenir professionnel.
</footer>

</body>
</html>