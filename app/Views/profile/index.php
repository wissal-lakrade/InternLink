<?php
$role = (int) $user['id_role'];

$roles = [
    1 => 'Étudiant',
    2 => 'Entreprise',
    3 => 'Lauréat'
];

$fields = match ($role) {
    1 => [
        'filiere' => 'Filière',
        'niveau_etude' => "Niveau d'études",
        'universite' => 'Université',
        'competences' => 'Compétences'
    ],
    2 => [
        'nom_entreprise' => "Nom de l'entreprise",
        'secteur' => "Secteur d'activité",
        'description' => 'Description',
        'adresse' => 'Adresse',
        'site_web' => 'Site web'
    ],
    3 => [
        'universite' => 'Université',
        'diplome' => 'Diplôme',
        'annee_diplomation' => 'Année de diplomation',
        'poste_actuel' => 'Poste actuel',
        'entreprise_actuelle' => 'Entreprise actuelle',
        'experience' => 'Expérience',
        'competences' => 'Compétences',
        'linkedin' => 'LinkedIn'
    ],
    default => []
};

$escape = fn($value) =>
    htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mon profil - InternLink</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/profile.css">
</head>

<body class="profile-page">

<header class="profile-header">
    <a href="index.php" class="brand">
        Intern<strong>Link</strong>
    </a>

    <a href="index.php">Retour à l'accueil</a>
</header>

<main class="profile-container">

    <?php if (!empty($_SESSION['succes'])): ?>
        <div class="profile-success">
            <?= $escape($_SESSION['succes']) ?>
        </div>
        <?php unset($_SESSION['succes']); ?>
    <?php endif; ?>

    <section class="profile-banner">

        <div class="profile-avatar">
            <?= $escape(
                strtoupper(
                    substr($user['prenom'], 0, 1) .
                    substr($user['nom'], 0, 1)
                )
            ) ?>
        </div>

        <div>
            <span class="profile-role">
                <?= $escape($roles[$role] ?? 'Utilisateur') ?>
            </span>

            <h1>
                <?= $escape($user['prenom'] . ' ' . $user['nom']) ?>
            </h1>

            <p>Bienvenue dans votre espace personnel.</p>
        </div>

        <a href="index.php?page=modifier-profil"
           class="profile-button">
            Modifier mon profil
        </a>

    </section>

    <section class="profile-card">

        <h2>Informations personnelles</h2>

        <div class="profile-grid">

            <?php foreach ([
                'nom' => 'Nom',
                'prenom' => 'Prénom',
                'email' => 'Adresse email',
                'telephone' => 'Téléphone'
            ] as $key => $label): ?>

                <div class="profile-field">
                    <span><?= $escape($label) ?></span>

                    <p>
                        <?= $escape($user[$key] ?: 'Non renseigné') ?>
                    </p>
                </div>

            <?php endforeach; ?>

        </div>

    </section>

    <?php if ($fields): ?>

        <section class="profile-card">

            <h2>Informations professionnelles</h2>

            <div class="profile-grid">

                <?php foreach ($fields as $key => $label): ?>

                    <div class="profile-field">

                        <span><?= $escape($label) ?></span>

                        <p>
                            <?= $escape(
                                ($profile[$key] ?? '') ?: 'Non renseigné'
                            ) ?>
                        </p>

                    </div>

                <?php endforeach; ?>

            </div>

        </section>

    <?php endif; ?>

</main>

</body>
</html>