<?php
$erreur = $_SESSION['erreur'] ?? '';
unset($_SESSION['erreur']);

// Pré-sélection depuis les liens de l'accueil (&role=etudiant, etc.)
$roles = [
    1 => ['cle' => 'etudiant',   'titre' => 'Étudiant',   'aide' => 'Je cherche un stage'],
    2 => ['cle' => 'entreprise', 'titre' => 'Entreprise', 'aide' => 'Je recrute'],
    3 => ['cle' => 'laureat',    'titre' => 'Lauréat',    'aide' => 'Je suis diplômé'],
];
$roleDemande = $_GET['role'] ?? '';

// [name, libellé, type, attributs, pleine largeur]
function champ(string $name, string $label, string $type = 'text', string $attrs = '', bool $large = false): void
{
    $classe = $large ? 'il-field il-field--wide' : 'il-field';
    echo "<div class=\"$classe\"><label for=\"$name\">$label</label>";
    if ($type === 'textarea') {
        echo "<textarea id=\"$name\" name=\"$name\" $attrs></textarea>";
    } elseif ($type === 'password') {
        echo "<span class=\"il-password\"><input type=\"password\" id=\"$name\" name=\"$name\" $attrs>"
           . "<button type=\"button\" class=\"il-eye\" data-target=\"$name\" aria-pressed=\"false\" hidden>Afficher</button></span>";
    } else {
        echo "<input type=\"$type\" id=\"$name\" name=\"$name\" $attrs>";
    }
    echo '</div>';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Inscription - InternLink</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;700;800&family=Manrope:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/style.css">
</head>
<body class="il-signup-page">
<main class="il-signup">

    <aside class="il-aside">
        <nav class="il-nav" aria-label="Navigation">
            <a class="brand brand-light" href="index.php">
                <span class="brand-mark" aria-hidden="true">IL</span>
                <span class="brand-name">Intern<strong>Link</strong></span>
            </a>
            <a class="il-home" href="index.php">Accueil</a>
        </nav>

        <div class="il-pitch">
            <h2>Votre prochain stage commence ici</h2>
            <p>InternLink réunit étudiants, entreprises et lauréats pour les stages, l’emploi et le partage d’expérience.</p>
        </div>

        <svg class="il-art" viewBox="0 0 420 250" role="img" aria-label="Un parcours reliant un étudiant, une entreprise et un lauréat">
            <circle cx="210" cy="125" r="112" fill="#8fb4e3" opacity=".08"/>
            <path d="M80 182C130 70 170 80 210 125S300 190 342 68" fill="none" stroke="#8fb4e3" stroke-width="3" stroke-dasharray="3 10" stroke-linecap="round"/>
            <g transform="translate(80 182)">
                <circle r="44" fill="#f8f4ec"/>
                <path d="M-25-7L0-19 25-7 0 5Z" fill="#0e2347"/>
                <path d="M-14 1v12q14 10 28 0V1L0 8Z" fill="#0e2347"/>
                <path d="M21-5v19" stroke="#1f9d6e" stroke-width="3"/>
            </g>
            <g transform="translate(210 125)">
                <rect x="-52" y="-42" width="104" height="84" rx="18" fill="#fff"/>
                <path d="M-12-13v-8h24v8" fill="none" stroke="#0e2347" stroke-width="4"/>
                <rect x="-30" y="-13" width="60" height="38" rx="7" fill="#0e2347"/>
                <path d="M-30 3h60" stroke="#8fb4e3" stroke-width="3"/>
                <rect x="-6" y="-2" width="12" height="10" rx="3" fill="#1f9d6e"/>
            </g>
            <g transform="translate(342 68)">
                <circle r="42" fill="#1f9d6e"/>
                <path d="M-17 1l11 11 23-24" fill="none" stroke="#fff" stroke-width="7" stroke-linecap="round" stroke-linejoin="round"/>
            </g>
        </svg>
    </aside>

    <section class="il-main">
        <div class="il-card">
            <h1>Créer un compte</h1>
            <p class="il-intro">Choisissez votre profil, puis complétez vos informations.</p>

            <?php if ($erreur): ?>
                <p class="il-error" role="alert"><?= htmlspecialchars($erreur) ?></p>
            <?php endif; ?>

            <form action="index.php?page=inscription" method="POST" id="signup-form">
                <fieldset id="id_role" class="il-roles">
                    <legend>Type de compte</legend>
                    <?php foreach ($roles as $id => $role): ?>
                        <label class="il-role">
                            <input type="radio" name="id_role" value="<?= $id ?>" required <?= $roleDemande === $role['cle'] ? 'checked' : '' ?>>
                            <span><strong><?= $role['titre'] ?></strong><small><?= $role['aide'] ?></small></span>
                        </label>
                    <?php endforeach; ?>
                </fieldset>

                <div class="il-grid">
                    <?php
                    champ('nom', 'Nom', 'text', 'required autocomplete="family-name"');
                    champ('prenom', 'Prénom', 'text', 'required autocomplete="given-name"');
                    champ('email', 'Email', 'email', 'required autocomplete="email"');
                    champ('telephone', 'Téléphone', 'tel', 'autocomplete="tel"');
                    champ('mot_de_passe', 'Mot de passe', 'password', 'required autocomplete="new-password"');
                    champ('confirmation', 'Confirmer le mot de passe', 'password', 'required autocomplete="new-password"');
                    ?>
                </div>

                <fieldset id="student-fields" class="il-extra il-grid" data-role="1">
                    <legend>Informations étudiant</legend>
                    <?php
                    champ('filiere', 'Filière');
                    champ('niveau_etude', 'Niveau d’études');
                    champ('universite_etudiant', 'Université', 'text', '', true);
                    ?>
                </fieldset>

                <fieldset id="company-fields" class="il-extra il-grid" data-role="2">
                    <legend>Informations entreprise</legend>
                    <?php
                    champ('nom_entreprise', 'Nom de l’entreprise', 'text', 'data-required autocomplete="organization"');
                    champ('secteur', 'Secteur');
                    champ('description', 'Description', 'textarea', 'rows="4"', true);
                    champ('adresse', 'Adresse', 'text', 'autocomplete="street-address"', true);
                    champ('site_web', 'Site web', 'url', 'placeholder="https://"', true);
                    ?>
                </fieldset>

                <fieldset id="alumni-fields" class="il-extra il-grid" data-role="3">
                    <legend>Informations lauréat</legend>
                    <?php
                    champ('universite_laureat', 'Université');
                    champ('diplome', 'Diplôme');
                    champ('annee_diplomation', 'Année de diplomation', 'number', 'min="1950" max="' . date('Y') . '"');
                    champ('poste_actuel', 'Poste actuel');
                    champ('entreprise_actuelle', 'Entreprise actuelle', 'text', '', true);
                    ?>
                </fieldset>

                <button type="submit" class="il-submit">Créer mon compte</button>
            </form>

            <p class="il-login">Vous avez déjà un compte ? <a href="index.php?page=connexion">Se connecter</a></p>
        </div>
    </section>
</main>
<script src="js/inscription.js"></script>
</body>
</html>