<?php
$role = (int) $user['id_role'];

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

$types = [
    'email' => 'email',
    'telephone' => 'tel',
    'annee_diplomation' => 'number',
    'site_web' => 'url',
    'linkedin' => 'url'
];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Modifier mon profil - InternLink</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/profile.css">
</head>

<body class="profile-page">

<header class="profile-header">

    <a href="index.php" class="brand">
        Intern<strong>Link</strong>
    </a>

    <a href="index.php?page=profil">
        Retour au profil
    </a>

</header>

<main class="profile-container">

    <section class="profile-card">

        <h1>Modifier mon profil</h1>
        <p>Actualisez vos informations personnelles et professionnelles.</p>

        <?php if (!empty($_SESSION['erreur'])): ?>

            <div class="profile-error">
                <?= $escape($_SESSION['erreur']) ?>
            </div>

            <?php unset($_SESSION['erreur']); ?>

        <?php endif; ?>

        <form method="POST"
              action="index.php?page=update-profil"
              class="profile-form">

            <input type="hidden"
                   name="csrf_token"
                   value="<?= $escape($_SESSION['csrf_profile']) ?>">

            <h2>Informations personnelles</h2>

            <div class="profile-grid">

                <?php foreach ([
                    'nom' => 'Nom',
                    'prenom' => 'Prénom',
                    'email' => 'Adresse email',
                    'telephone' => 'Téléphone'
                ] as $key => $label): ?>

                    <div class="form-field">

                        <label for="<?= $key ?>">
                            <?= $escape($label) ?>
                        </label>

                        <input
                            id="<?= $key ?>"
                            type="<?= $types[$key] ?? 'text' ?>"
                            name="<?= $key ?>"
                            value="<?= $escape($user[$key] ?? '') ?>"
                            maxlength="<?= match ($key) {
                                'email' => 150,
                                'telephone' => 20,
                                default => 100
                            } ?>"
                            <?= $key !== 'telephone' ? 'required' : '' ?>
                        >

                    </div>

                <?php endforeach; ?>

            </div>

            <?php if ($fields): ?>

                <h2>Informations professionnelles</h2>

                <div class="profile-grid">

                    <?php foreach ($fields as $key => $label): ?>

                        <div class="form-field">

                            <label for="<?= $key ?>">
                                <?= $escape($label) ?>
                            </label>

                            <?php if (in_array($key, [
                                'description',
                                'experience',
                                'competences'
                            ], true)): ?>

                                <textarea
                                    id="<?= $key ?>"
                                    name="<?= $key ?>"
                                    rows="4"
                                ><?= $escape($profile[$key] ?? '') ?></textarea>

                            <?php else: ?>

                                <input
                                    id="<?= $key ?>"
                                    type="<?= $types[$key] ?? 'text' ?>"
                                    name="<?= $key ?>"
                                    value="<?= $escape($profile[$key] ?? '') ?>"
                                    <?= $key === 'nom_entreprise'
                                        ? 'required' : '' ?>
                                >

                            <?php endif; ?>

                        </div>

                    <?php endforeach; ?>

                </div>

            <?php endif; ?>

            <div class="profile-actions">

                <a href="index.php?page=profil"
                   class="profile-cancel">
                    Annuler
                </a>

                <button type="submit" class="profile-button">
                    Enregistrer les modifications
                </button>

            </div>

        </form>

    </section>

</main>

</body>
</html>