<?php

function escapeStudent($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$indicateurs = [
    ['Offres disponibles', $stats['offres'], 'sd-blue', 'offres'],
    ['Mes candidatures', $stats['candidatures'], 'sd-navy', 'mes-candidatures'],
    ['Entretiens', $stats['entretiens'], 'sd-purple', 'mes-candidatures'],
    ['Candidatures acceptées', $stats['acceptees'], 'sd-green', 'mes-candidatures']
];

$statusClasses = [
    'En attente' => 'mc-pending',
    'En cours d examen' => 'mc-review',
    'Entretien' => 'mc-interview',
    'Acceptée' => 'mc-accepted',
    'Refusée' => 'mc-refused'
];

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Espace étudiant - InternLink</title>

    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/candidatures.css">
    <link rel="stylesheet" href="css/student.css">
</head>
<body class="sd-body">

<div class="sd-layout">

    <aside class="sd-sidebar">

        <a href="index.php" class="sd-brand">
            InternLink
        </a>

        <span class="sd-role">ESPACE ÉTUDIANT</span>

        <div class="sd-user">

            <div class="sd-avatar">
                <?= escapeStudent(
                    mb_strtoupper(
                        mb_substr($_SESSION['prenom'] ?? 'E', 0, 1)
                    )
                ) ?>
            </div>

            <div>
                <strong>
                    <?= escapeStudent($_SESSION['prenom'] ?? '') ?>
                    <?= escapeStudent($_SESSION['nom'] ?? '') ?>
                </strong>

                <small>Étudiant</small>
            </div>

        </div>

        <nav class="sd-nav">

            <a href="index.php?page=espace-etudiant" class="sd-active">
                Tableau de bord
            </a>

            <span class="sd-disabled">
                Mon profil
            </span>

            <a href="index.php?page=offres">
                Offres disponibles
            </a>

            <a href="index.php?page=mes-candidatures">
                Mes candidatures
            </a>

            <span class="sd-disabled">
                Mes stages
            </span>

            <a href="index.php">
                Page d'accueil
            </a>

        </nav>

        <a href="index.php?page=deconnexion" class="sd-logout">
            Se déconnecter
        </a>

    </aside>

    <main class="sd-main">

        <header class="sd-topbar">

            <span>Mon espace professionnel</span>

            <small><?= date('d/m/Y') ?></small>

        </header>

        <section class="sd-welcome">

            <span>BIENVENUE SUR INTERNLINK</span>

            <h1>
                Bonjour, <?= escapeStudent($_SESSION['prenom'] ?? '') ?>
            </h1>

            <p>
                Construisez votre avenir professionnel,
                découvrez de nouvelles opportunités
                et suivez vos candidatures.
            </p>

            <a href="index.php?page=offres" class="sd-primary">
                Explorer les offres
            </a>

        </section>

        <section class="sd-stats">

            <?php foreach ($indicateurs as $indicateur): ?>

                <a href="index.php?page=<?= escapeStudent($indicateur[3]) ?>"
                   class="sd-stat <?= escapeStudent($indicateur[2]) ?>">

                    <span>
                        <?= escapeStudent($indicateur[0]) ?>
                    </span>

                    <strong>
                        <?= (int) $indicateur[1] ?>
                    </strong>

                    <small>Consulter &rarr;</small>

                </a>

            <?php endforeach; ?>

        </section>

        <div class="sd-panels">

            <section class="sd-panel">

                <div class="sd-panel-header">
                    <h2>Candidatures récentes</h2>

                    <a href="index.php?page=mes-candidatures">
                        Voir tout
                    </a>
                </div>

                <?php if (empty($candidaturesRecentes)): ?>

                    <p class="sd-empty">
                        Vous n'avez pas encore envoyé de candidature.
                    </p>

                <?php else: ?>

                    <?php foreach ($candidaturesRecentes as $candidature): ?>

                        <article class="sd-item">

                            <div>
                                <h3>
                                    <?= escapeStudent($candidature['titre']) ?>
                                </h3>

                                <p>
                                    <?= escapeStudent(
                                        $candidature['nom_entreprise']
                                        ?? ($candidature['auteur_prenom'] . ' ' .
                                            $candidature['auteur_nom'])
                                    ) ?>
                                </p>

                                <small>
                                    <?= escapeStudent(
                                        date(
                                            'd/m/Y',
                                            strtotime($candidature['date_candidature'])
                                        )
                                    ) ?>
                                </small>
                            </div>

                            <span class="mc-status <?= escapeStudent(
                                $statusClasses[$candidature['statut']] ?? ''
                            ) ?>">
                                <?= escapeStudent(
                                    $candidature['statut'] === 'En cours d examen'
                                    ? "En cours d'examen"
                                    : $candidature['statut']
                                ) ?>
                            </span>

                        </article>

                    <?php endforeach; ?>

                <?php endif; ?>

            </section>

            <section class="sd-panel">

                <div class="sd-panel-header">

                    <h2>Dernières opportunités</h2>

                    <a href="index.php?page=offres">
                        Voir tout
                    </a>

                </div>

                <?php if (empty($offresRecentes)): ?>

                    <p class="sd-empty">
                        Aucune offre disponible actuellement.
                    </p>

                <?php else: ?>

                    <?php foreach ($offresRecentes as $offre): ?>

                        <article class="sd-item">

                            <div>

                                <h3>
                                    <?= escapeStudent($offre['titre']) ?>
                                </h3>

                                <p>
                                    <?= escapeStudent(
                                        $offre['nom_entreprise']
                                        ?? ($offre['auteur_prenom'] . ' ' .
                                            $offre['auteur_nom'])
                                    ) ?>
                                </p>

                                <small>
                                    <?= escapeStudent($offre['lieu']) ?>
                                    -
                                    <?= escapeStudent($offre['type_offre']) ?>
                                </small>

                            </div>

                            <span class="sd-places">
                                <?= (int) $offre['places_disponibles'] ?>
                                place(s)
                            </span>

                        </article>

                    <?php endforeach; ?>

                <?php endif; ?>

            </section>

        </div>

        <footer class="sd-footer">
            InternLink - Votre avenir professionnel commence ici.
        </footer>

    </main>

</div>

</body>
</html>