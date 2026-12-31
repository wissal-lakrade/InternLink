<?php

$role = (int) $user['id_role'];

$roles = [
    1 => 'Étudiant',
    2 => 'Entreprise',
    3 => 'Lauréat'
];

$roleName = $roles[$role] ?? 'Utilisateur';

$escape = fn($value) =>
    htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');

$fullName = $user['prenom'] . ' ' . $user['nom'];

$initial = mb_strtoupper(
    mb_substr($user['prenom'], 0, 1)
);

$personalFields = [
    'nom' => 'Nom',
    'prenom' => 'Prénom',
    'email' => 'Adresse email',
    'telephone' => 'Téléphone'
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

$sectionTitle = match ($role) {
    1 => 'Parcours universitaire',
    2 => "Informations de l'entreprise",
    3 => 'Parcours professionnel',
    default => 'Informations professionnelles'
};

$types = [
    'email' => 'email',
    'telephone' => 'tel',
    'annee_diplomation' => 'number',
    'site_web' => 'url',
    'linkedin' => 'url'
];

$groups = [
    'Informations personnelles' => [
        'fields' => $personalFields,
        'data' => $user
    ],
    $sectionTitle => [
        'fields' => $fields,
        'data' => $profile ?? []
    ]
];

$values = [];
foreach ($groups as $group) {
    foreach ($group['fields'] as $key => $label) {
        $values[] = trim((string) ($group['data'][$key] ?? ''));
    }
}
if ($role === 1) $values[] = $profile['cv'] ?? '';
$completion = (int) round(100 * count(array_filter($values, fn($v) => $v !== '')) / max(1, count($values)));
?>

<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>
        <?= $isEditing ? 'Modifier mon profil' : 'Mon profil' ?>
        - InternLink
    </title>

    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/student.css">
    <link rel="stylesheet" href="css/profile.css">

<style>
.pf-body .pf-photo-img{width:100%;height:100%;object-fit:cover;border-radius:50%;display:block}.pf-body .sd-avatar,.pf-body .pf-avatar{overflow:hidden;flex-shrink:0}.pf-photo-editor{margin-bottom:20px}.pf-photo-editor .pf-upload-form{display:flex;gap:12px;flex-wrap:wrap;align-items:center}.pf-photo-editor input[type=file]{max-width:100%}
</style></head>

<body class="sd-body pf-body">

<div class="sd-layout">

    <!-- MENU LATERAL DE WISSAL -->

    <aside class="sd-sidebar">

        <a href="index.php" class="sd-brand">
            InternLink
        </a>

        <span class="sd-role">
            ESPACE <?= $escape(mb_strtoupper($roleName)) ?>
        </span>

        <div class="sd-user">

            <div class="sd-avatar">
                <?php if (!empty($user['photo_profil'])): ?><img class="pf-photo-img" src="index.php?page=profil&amp;photo=1" alt="Photo de profil"><?php else: ?><?= $escape($initial) ?><?php endif; ?>
            </div>

            <div>

                <strong>
                    <?= $escape($fullName) ?>
                </strong>

                <small>
                    <?= $escape($roleName) ?>
                </small>

            </div>

        </div>

        <nav class="sd-nav">

            <?php if ($role === 1): ?>

                <a href="index.php?page=espace-etudiant">
                    Tableau de bord
                </a>

            <?php endif; ?>

            <a href="index.php?page=profil"
               class="sd-active">
                Mon profil
            </a>

            <?php if ($role === 1): ?>

                <a href="index.php?page=offres">
                    Offres disponibles
                </a>

                <a href="index.php?page=mes-candidatures">
                    Mes candidatures
                </a>

                <a href="index.php?page=mes-stages">
                    Mes stages
                </a>

            <?php elseif ($role === 2): ?>

                <span class="sd-disabled">
                    Publier une offre
                </span>

                <span class="sd-disabled">
                    Mes offres
                </span>

                <span class="sd-disabled">
                    Candidatures reçues
                </span>

            <?php elseif ($role === 3): ?>

                <span class="sd-disabled">
                    Publier une offre
                </span>

                <span class="sd-disabled">
                    Mes offres
                </span>

                <span class="sd-disabled">
                    Mentorat
                </span>

            <?php endif; ?>

            <a href="index.php">
                Page d'accueil
            </a>

        </nav>

        <a href="index.php?page=deconnexion"
           class="sd-logout">
            Se déconnecter
        </a>

    </aside>

    <!-- CONTENU PRINCIPAL -->

    <main class="sd-main pf-main">

        <header class="sd-topbar">

            <span>Mon espace professionnel</span>

            <small><?= date('d/m/Y') ?></small>

        </header>

        <!-- BANNIERE -->

        <section class="sd-welcome pf-welcome">

            <span>MON ESPACE PERSONNEL</span>

            <h1>
                <?= $isEditing
                    ? 'Modifier mon profil'
                    : 'Mon profil' ?>
            </h1>

            <p>
                <?= $isEditing
                    ? 'Actualisez vos informations personnelles et professionnelles.'
                    : 'Gérez vos informations et valorisez votre parcours professionnel.' ?>
            </p>

            <?php if ($isEditing): ?>

                <a href="index.php?page=profil"
                   class="sd-primary">
                    Retour à mon profil
                </a>

            <?php else: ?>

                <a href="index.php?page=modifier-profil"
                   class="sd-primary">
                    Modifier mon profil
                </a>

            <?php endif; ?>

        </section>

        <!-- MESSAGES -->

        <?php foreach ([
            'succes' => 'pf-success',
            'erreur' => 'pf-error'
        ] as $key => $class): ?>

            <?php if (!empty($_SESSION[$key])): ?>

                <div class="pf-alert <?= $class ?>">
                    <?= $escape($_SESSION[$key]) ?>
                </div>

                <?php unset($_SESSION[$key]); ?>

            <?php endif; ?>

        <?php endforeach; ?>

        <?php if (!$isEditing): ?>
            <section class="sd-panel pf-identity">
                <div class="pf-avatar"><?php if (!empty($user['photo_profil'])): ?><img class="pf-photo-img" src="index.php?page=profil&amp;photo=1" alt="Photo de profil"><?php else: ?><?= $escape($initial) ?><?php endif; ?></div>
                <div class="pf-identity-text">
                    <h2><?= $escape($fullName) ?></h2>
                    <p><?= $escape($roleName) ?> · <?= $escape($profile['filiere'] ?? $profile['poste_actuel'] ?? $profile['nom_entreprise'] ?? 'InternLink') ?></p>
                    <span class="sd-places">Compte actif</span>
                </div>
                <div class="pf-progress">
                    <div><span>Profil complété</span><b><?= $completion ?> %</b></div>
                    <progress value="<?= $completion ?>" max="100"></progress>
                    <small>Complétez vos informations pour valoriser votre parcours.</small>
                </div>
            </section>
        <?php endif; ?>

        <?php if ($isEditing): ?>
        <section class="sd-panel pf-panel pf-photo-editor">
            <div class="sd-panel-header"><h2>Photo de profil</h2></div>
            <div class="pf-avatar"><?php if (!empty($user['photo_profil'])): ?><img class="pf-photo-img" src="index.php?page=profil&amp;photo=1" alt="Photo de profil"><?php else: ?><?= $escape($initial) ?><?php endif; ?></div>
            <form class="pf-upload-form" method="POST" action="index.php?page=update-profil" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token" value="<?= $escape($_SESSION['csrf_profile'] ?? '') ?>">
                <label for="photo">Choisir une photo</label>
                <input type="file" id="photo" name="photo" accept="image/jpeg,image/png,image/webp" required>
                <small>JPG, PNG ou WebP · 2 Mo maximum</small>
                <button class="pf-submit" name="photo_action" value="upload">Enregistrer la photo</button>
            </form>
            <?php if (!empty($user['photo_profil'])): ?>
            <form method="POST" action="index.php?page=update-profil" onsubmit="return confirm('Supprimer votre photo ?');">
                <input type="hidden" name="csrf_token" value="<?= $escape($_SESSION['csrf_profile'] ?? '') ?>">
                <button class="pf-delete" name="photo_action" value="delete">Supprimer la photo</button>
            </form>
            <?php endif; ?>
        </section>
        <?php endif; ?>
        <!-- DEBUT DU FORMULAIRE -->

        <?php if ($isEditing): ?>

            <form class="pf-form"
                  method="POST"
                  action="index.php?page=update-profil">

                <input type="hidden"
                       name="csrf_token"
                       value="<?= $escape(
                           $_SESSION['csrf_profile'] ?? ''
                       ) ?>">

        <?php endif; ?>

        <div class="pf-cards">
        <!-- INFORMATIONS DU PROFIL -->

        <?php foreach ($groups as $title => $group): ?>

            <?php if (empty($group['fields'])) continue; ?>

            <section class="sd-panel pf-panel">

                <div class="sd-panel-header">

                    <h2><?= $escape($title) ?></h2>

                </div>

                <div class="pf-grid">

                    <?php foreach ($group['fields'] as $key => $label): ?>

                        <?php

                        $value = $group['data'][$key] ?? '';

                        $longField = in_array($key, [
                            'competences',
                            'description',
                            'experience'
                        ], true);

                        $required = in_array($key, [
                            'nom',
                            'prenom',
                            'email',
                            'nom_entreprise'
                        ], true);

                        ?>

                        <div class="pf-field <?= $longField
                            ? 'pf-full'
                            : '' ?>">

                            <?php if ($isEditing): ?>

                                <label for="<?= $escape($key) ?>">

                                    <?= $escape($label) ?>

                                    <?= $required ? '*' : '' ?>

                                </label>

                                <?php if ($longField): ?>

                                    <textarea
                                        id="<?= $escape($key) ?>"
                                        name="<?= $escape($key) ?>"
                                        rows="4"
                                        placeholder="<?= $key === 'competences'
                                            ? 'Ex : Python, SQL, Java'
                                            : 'Renseignez vos informations' ?>"
                                    ><?= $escape($value) ?></textarea>

                                <?php else: ?>

                                    <input
                                        id="<?= $escape($key) ?>"
                                        name="<?= $escape($key) ?>"
                                        type="<?= $types[$key] ?? 'text' ?>"
                                        value="<?= $escape($value) ?>"
                                        <?php if (isset($personalFields[$key])): ?>
                                            maxlength="<?= match ($key) {
                                                'email' => 150,
                                                'telephone' => 20,
                                                default => 100
                                            } ?>"
                                        <?php endif; ?>
                                        <?= $required ? 'required' : '' ?>
                                    >

                                <?php endif; ?>

                            <?php else: ?>

                                <span class="pf-label">
                                    <?= $escape($label) ?>
                                </span>

                                <?php if ($key === 'competences' && trim((string) $value) !== ''): ?>

                                    <div class="pf-tags">

                                        <?php foreach (preg_split('/[,;\r\n]+/', (string) $value) as $skill): ?>

                                            <?php if (trim($skill) === '') continue; ?>

                                            <span class="sd-places">
                                                <?= $escape(trim($skill)) ?>
                                            </span>

                                        <?php endforeach; ?>

                                    </div>

                                <?php else: ?>

                                    <strong class="pf-value">

                                        <?= $escape(
                                            trim((string) $value) !== ''
                                                ? $value
                                                : 'Non renseigné'
                                        ) ?>

                                    </strong>

                                <?php endif; ?>

                            <?php endif; ?>

                        </div>

                    <?php endforeach; ?>

                </div>

            </section>

        <?php endforeach; ?>
        </div>

        <?php if ($isEditing): ?>

                <div class="pf-actions">

                    <a href="index.php?page=profil"
                       class="pf-cancel">
                        Annuler
                    </a>

                    <button type="submit"
                            class="pf-submit">
                        Enregistrer les modifications
                    </button>

                </div>

            </form>

        <?php elseif ($role === 1): ?>
            <section class="sd-panel pf-panel pf-cv-panel">
                <div class="sd-panel-header"><h2>Mon CV</h2></div>
                <div class="pf-cv">
                    <div class="pf-document">
                        <span class="pf-pdf">PDF</span>
                        <div><h3><?= !empty($profile['cv']) ? 'Mon CV professionnel' : 'Valorisez votre candidature' ?></h3>
                        <p><?= !empty($profile['cv']) ? 'Document enregistré' : 'Ajoutez votre CV au format PDF.' ?></p></div>
                    </div>
                    <?php if (!empty($profile['cv'])): ?>
                        <div class="pf-actions">
                            <a class="pf-cancel" href="index.php?page=voir-cv" target="_blank" rel="noopener">Consulter</a>
                            <a class="pf-submit" href="index.php?page=telecharger-cv">Télécharger</a>
                            <form method="POST" action="index.php?page=supprimer-cv" onsubmit="return confirm('Supprimer votre CV ?');">
                                <input type="hidden" name="csrf_token" value="<?= $escape($_SESSION['csrf_cv'] ?? '') ?>">
                                <button class="pf-delete" type="submit">Supprimer</button>
                            </form>
                        </div>
                    <?php endif; ?>
                    <form class="pf-upload-form" method="POST" action="index.php?page=upload-cv" enctype="multipart/form-data">
                        <input type="hidden" name="csrf_token" value="<?= $escape($_SESSION['csrf_cv'] ?? '') ?>">
                        <label for="cv">Sélectionner votre CV</label>
                        <input type="file" id="cv" name="cv" accept=".pdf,application/pdf" required>
                        <small>PDF uniquement · 5 Mo maximum</small>
                        <button class="pf-submit" type="submit"><?= !empty($profile['cv']) ? 'Remplacer mon CV' : 'Enregistrer mon CV' ?></button>
                    </form>
                </div>
            </section>
        <?php endif; ?>

        <footer class="sd-footer">
            InternLink - Votre avenir professionnel commence ici.
        </footer>

    </main>

</div>

</body>
</html>
