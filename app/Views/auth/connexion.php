
<?php
$erreur = $_SESSION['erreur'] ?? '';
unset($_SESSION['erreur']);

$succes = $_SESSION['succes'] ?? '';
unset($_SESSION['succes']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Connexion – InternLink</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;700;800&family=Manrope:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="css/style.css">
</head>

<body class="il-signup-page">

<div class="il-signup">

    <aside class="il-aside">
        <a href="index.php" class="il-logo">
            <span>IL</span>
            InternLink
        </a>

        <div class="il-pitch">
            <p class="il-eyebrow">HEUREUX DE VOUS REVOIR</p>

            <h2>Votre avenir professionnel continue ici.</h2>

            <p>
                Retrouvez vos opportunités, vos candidatures
                et votre réseau professionnel sur InternLink.
            </p>

            <div class="il-art">
                <svg viewBox="0 0 420 300" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect x="65" y="35" width="290" height="210" rx="20" fill="#FFFFFF" fill-opacity=".12"/>
                    <rect x="85" y="55" width="250" height="170" rx="12" fill="#FFFFFF"/>
                    <rect x="105" y="78" width="90" height="10" rx="5" fill="#8FB4E3"/>
                    <rect x="105" y="101" width="145" height="7" rx="3.5" fill="#DCE5F1"/>
                    <rect x="105" y="119" width="120" height="7" rx="3.5" fill="#DCE5F1"/>
                    <rect x="105" y="151" width="65" height="48" rx="8" fill="#E6EEFA"/>
                    <rect x="181" y="151" width="65" height="48" rx="8" fill="#FFF0D8"/>
                    <rect x="257" y="151" width="58" height="48" rx="8" fill="#DDF2E9"/>
                    <path d="M45 245H375L350 265H70L45 245Z" fill="#8FB4E3"/>
                    <circle cx="310" cy="48" r="25" fill="#FFDCDC"/>
                    <path d="M303 48L309 54L319 42" stroke="#0E2347" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
        </div>

        <p class="il-aside-footer">Stages · Emploi · Réseau professionnel</p>
    </aside>

    <main class="il-main">
        <div class="il-card">

            <a href="index.php" class="il-back">← Retour à l'accueil</a>

            <div class="il-heading">
                <p class="il-eyebrow">ESPACE PERSONNEL</p>
                <h1>Se connecter</h1>
                <p>Connectez-vous pour accéder à votre espace InternLink.</p>
            </div>

            <?php if ($erreur): ?>
                <div class="il-alert il-alert-error">
                    <?= htmlspecialchars($erreur) ?>
                </div>
            <?php endif; ?>

            <?php if ($succes): ?>
                <div class="il-alert il-alert-success">
                    <?= htmlspecialchars($succes) ?>
                </div>
            <?php endif; ?>

            <form action="index.php?page=connexion" method="POST" class="il-form">

                <div class="il-field">
                    <label for="email">Adresse email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="exemple@email.com"
                        autocomplete="email"
                        required
                    >
                </div>

                <div class="il-field">
                    <label for="mot_de_passe">Mot de passe</label>
                    <input
                        type="password"
                        id="mot_de_passe"
                        name="mot_de_passe"
                        placeholder="Votre mot de passe"
                        autocomplete="current-password"
                        required
                    >
                </div>

                <button type="submit" class="il-submit">
                    Se connecter →
                </button>

            </form>

            <p class="il-login-link">
                Vous n'avez pas encore de compte ?
                <a href="index.php?page=inscription">Créer un compte</a>
            </p>

        </div>
    </main>

</div>

</body>
</html>
