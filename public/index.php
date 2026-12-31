<?php
ob_start();
// Gestion des sessions
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Gestion de la page demandée
$page = $_GET['page'] ?? 'accueil';
// InternLink: controle du statut de session
if (!empty($_SESSION['id_user']) && $page !== 'deconnexion') {
    require_once __DIR__ . '/../config/Database.php';
    try {
        $accessCheck = Database::getConnection()->prepare(
            "SELECT statut,id_role FROM users WHERE id_user = :id"
        );
        $accessCheck->execute(['id'=>(int)$_SESSION['id_user']]);
        $accessUser = $accessCheck->fetch(PDO::FETCH_ASSOC);
        if (!$accessUser || $accessUser['statut'] !== 'Actif' ||
            (int)$accessUser['id_role'] !== (int)($_SESSION['id_role'] ?? 0)) {
            $_SESSION = [];
            if (ini_get('session.use_cookies')) {
                $cookie = session_get_cookie_params();
                setcookie(session_name(),'',time()-42000,$cookie['path'],$cookie['domain'],$cookie['secure'],$cookie['httponly']);
            }
            session_destroy();
            header('Location: index.php?page=connexion');
            exit;
        }
    } catch (Throwable $e) {
        error_log($e->getMessage());
        http_response_code(503);
        exit('Service momentanément indisponible.');
    }
}

if ($page === 'deconnexion') {

    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();

        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }

    session_destroy();

    header('Location: index.php?page=connexion');
    exit;
}

// Middleware d'authentification
require_once __DIR__ . '/../app/Middleware/AuthMiddleware.php';

// Protection des routes selon les rôles
$protectedRoutes = [
    'espace-etudiant'     => [1],
    'espace-entreprise'   => [2],
    'espace-laureat'      => [3],
    'espace-coordinateur' => [4],
    'espace-admin'        => [5],
    'mes-candidatures'    => [1],
    'mes-stages'          => [1],
    'postuler'            => [1],
    'deposer-rapport'     => [1],
    'profil'             => [1, 2, 3, 4, 5],
    'modifier-profil'    => [1, 2, 3, 4, 5],
    'update-profil'      => [1, 2, 3, 4, 5],
    'upload-cv'      => [1],
    'voir-cv'        => [1],
    'telecharger-cv' => [1],
    'supprimer-cv'   => [1],
];

if (isset($protectedRoutes[$page])) {
    AuthMiddleware::requireRole($protectedRoutes[$page]);
}

// ==========================================
// GESTION DES PROFILS — AYA
// ==========================================

if (in_array($page, [
    'profil',
    'modifier-profil',
    'update-profil',
    'upload-cv',
    'voir-cv',
    'telecharger-cv',
    'supprimer-cv'
], true)) {

    require_once __DIR__ . '/../app/Controllers/ProfileController.php';

    $controller = new ProfileController();

    switch ($page) {

        case 'profil':
            $controller->index();
            break;

        case 'modifier-profil':
            $controller->edit();
            break;

        case 'update-profil':
            $controller->update();
            break;
            case 'upload-cv':
    $controller->uploadCv();
    break;

case 'voir-cv':
    $controller->viewCv();
    break;

case 'telecharger-cv':
    $controller->viewCv(true);
    break;

case 'supprimer-cv':
    $controller->deleteCv();
    break;
    }

    exit;
}

// ==========================================
// ESPACE ETUDIANT — WISSAL
// ==========================================

// Tableau de bord étudiant
if ($page === 'espace-etudiant') {

    require_once __DIR__ . '/../app/Controllers/StudentController.php';

    $controller = new StudentController();
    $controller->dashboard();

    exit;
}

// Dépôt du rapport de stage
if ($page === 'deposer-rapport') {

    require_once __DIR__ . '/../app/Controllers/InternshipController.php';

    $controller = new InternshipController();
    $controller->deposerRapport();

    exit;
}

// Gestion de mes stages
if ($page === 'mes-stages') {

    require_once __DIR__ . '/../app/Controllers/InternshipController.php';

    $controller = new InternshipController();
    $controller->mesStages();

    exit;
}

// Gestion de mes candidatures
if ($page === 'mes-candidatures') {

    require_once __DIR__ . '/../app/Controllers/ApplicationController.php';

    $controller = new ApplicationController();
    $controller->mesCandidatures();

    exit;
}

// Postuler à une offre
if ($page === 'postuler') {

    require_once __DIR__ . '/../app/Controllers/ApplicationController.php';

    $controller = new ApplicationController();
    $controller->postuler();

    exit;
}
if (in_array($page, ['publier-offre', 'mes-offres'], true)) {

    require_once __DIR__ . '/../app/Controllers/PublisherController.php';

    $controller = new PublisherController();
    $controller->index($page);

    exit;
}

if ($page === 'candidatures-recues') {
    require_once __DIR__ . '/../app/Controllers/RecruiterApplicationController.php';
    (new RecruiterApplicationController())->index();
    exit;
}

if ($page === 'coordinateur') {
    require_once __DIR__ . '/../app/Controllers/CoordinatorController.php';
    (new CoordinatorController())->index();
    exit;
}

if ($page === 'administration') {
    require_once __DIR__ . '/../app/Controllers/AdminController.php';
    (new AdminController())->index();
    exit;
}

if ($page === 'mentorat') {
    require_once __DIR__ . '/../app/Controllers/MentorshipController.php';
    (new MentorshipController())->index();
    exit;
}

// Gestion de la page des offres
if ($page === 'offres') {

    require_once __DIR__ . '/../app/Controllers/OfferController.php';

    $controller = new OfferController();
    $controller->index();

    exit;
}
// Gestion de la connexion
if ($page === 'connexion') {

    require_once __DIR__ . '/../app/Controllers/AuthController.php';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $controller = new AuthController();
        $controller->login();
    }

    require __DIR__ . '/../app/Views/auth/connexion.php';
    exit;
}
// Affichage du formulaire d'inscription
if ($page === 'inscription') {

    require_once __DIR__ . '/../app/Controllers/AuthController.php';

    // Traitement du formulaire
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $controller = new AuthController();
        $controller->register();
    }

    // Affichage de la vue
    require __DIR__ . '/../app/Views/auth/inscription.php';
    exit;
}
/**
 * InternLink - Page d'accueil
 * Emplacement : D:\InternLink\public\index.php
 *
 * Intégration MVC future : ce fichier deviendra une vue
 * (ex. app/Views/home.php) et les variables ci-dessous seront
 * fournies par un contrôleur (HomeController::index()).
 */

// URLs des pages : à remplacer par un routeur plus tard
$routes = [
    'accueil'  => 'index.php',
    'offres'   => 'index.php?page=offres',
    'apropos'  => 'index.php?page=a-propos',
    'contact'  => 'index.php?page=contact',
    'connexion' => 'index.php?page=connexion',
    'inscription' => 'index.php?page=inscription',
];

// Statistiques : null = pas encore de données (affiche un tiret).
// Plus tard : valeurs issues de la base de données via un modèle.
$stats = [
    'etudiants'   => null,
    'entreprises' => null,
    'offres'      => null,
    'laureats'    => null,
];

// Affiche une statistique de façon sûre
function formatStat(?int $valeur): string
{
    return $valeur === null ? '—' : number_format($valeur, 0, ',', ' ');
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>InternLink – Stages, emploi et mise en relation professionnelle</title>
    <meta name="description" content="InternLink met en relation étudiants, entreprises, lauréats et coordinateurs pour les stages et l'emploi.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;700;800&family=Manrope:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<!-- ============ A. BARRE DE NAVIGATION ============ -->
<header class="header">
    <div class="container nav">
        <a class="brand" href="<?= $routes['accueil'] ?>" aria-label="InternLink – accueil">
            <span class="brand-mark" aria-hidden="true">IL</span>
            <span class="brand-name">Intern<strong>Link</strong></span>
        </a>

        <input type="checkbox" id="menu-toggle" class="menu-toggle" aria-label="Ouvrir le menu">
        <label for="menu-toggle" class="menu-burger" aria-hidden="true"><span></span></label>

        <nav class="nav-links" aria-label="Navigation principale">
            <a href="<?= $routes['accueil'] ?>" class="is-active">Accueil</a>
            <a href="<?= $routes['offres'] ?>">Offres</a>
            <?php if ((int) ($_SESSION['id_role'] ?? 0) === 1): ?>
    <a href="index.php?page=mes-candidatures">
        Mes candidatures
    </a>
<?php endif; ?>
            <a href="<?= $routes['apropos'] ?>">À propos</a>
            <a href="<?= $routes['contact'] ?>">Contact</a>
            <div class="nav-actions">
    <?php if (isset($_SESSION['id_user'])): ?>
        <a href="index.php?page=profil" class="btn btn-ghost">
    Mon profil
        </a>
        <span class="nav-user">
            Bonjour, <?= htmlspecialchars($_SESSION['prenom'] ?? 'Utilisateur') ?>
        </span>
        <?php if ((int)($_SESSION['id_role'] ?? 0) === 4): ?>
    <a href="index.php?page=coordinateur" class="btn btn-ghost">Espace coordinateur</a>
<?php endif; ?>
    <?php if ((int)($_SESSION['id_role'] ?? 0) === 5): ?>
    <a href="index.php?page=administration" class="btn btn-ghost">Administration</a>
<?php endif; ?>
    <?php if (in_array((int)($_SESSION['id_role'] ?? 0), [1,3], true)): ?>
    <a href="index.php?page=mentorat" class="btn btn-ghost">Mentorat</a>
<?php endif; ?>
    <a href="index.php?page=deconnexion" class="btn btn-accent">Déconnexion</a>
    <?php else: ?>
        <a href="<?= $routes['connexion'] ?>" class="btn btn-ghost">Se connecter</a>
        <a href="<?= $routes['inscription'] ?>" class="btn btn-accent">Créer un compte</a>
    <?php endif; ?>
</div>
        </nav>
    </div>
</header>

<main>

<!-- ============ B. HERO ============ -->
<section class="hero">
    <div class="container hero-grid">
        <div class="hero-text">
            <p class="hero-tag">Stages, emploi et réseau professionnel</p>
            <h1>Construisez votre avenir professionnel avec InternLink</h1>
            <p class="hero-lead">
                InternLink réunit étudiants, entreprises, lauréats et coordinateurs
                sur une même plateforme : trouvez une opportunité, suivez vos
                candidatures et bénéficiez de l'expérience de ceux qui sont passés
                par là.
            </p>
            <div class="hero-buttons">
                <a href="<?= $routes['offres'] ?>" class="btn btn-accent btn-lg">Découvrir les offres</a>
                <a href="<?= $routes['inscription'] ?>" class="btn btn-light btn-lg">Rejoindre InternLink</a>
            </div>
        </div>

        <figure class="hero-photo">
            <img src="images/prof_etud.png"
     alt="Un professeur accompagne une étudiante devant un ordinateur"
     width="1648"
     height="1024"
     fetchpriority="high">
            <figcaption class="hero-badge">
                <strong>Accompagnement</strong>
                <span>par des lauréats de la formation</span>
            </figcaption>
        </figure>
    </div>
</section>


<!-- ============ C. LES QUATRE ESPACES ============ -->
<section class="section" id="espaces">
    <div class="container">
        <div class="section-head">
            <h2>Un espace pour chaque acteur</h2>
            <p>Chaque profil dispose d'outils adaptés à son rôle dans le parcours stage et emploi.</p>
        </div>

        <div class="cards-4">

            <article class="card space">
                <div class="card-img">
                    <img src="images/etud_labo.png" alt="Étudiante travaillant dans un laboratoire" loading="lazy">
                </div>
                <div class="card-body">
                    <h3>Étudiants</h3>
                    <p>Parcourez les offres, postulez en quelques clics et suivez chaque candidature.</p>
                    <a href="<?= $routes['inscription'] ?>&amp;role=etudiant" class="link">Ouvrir mon espace étudiant</a>
                </div>
            </article>

            <article class="card space">
                <div class="card-img">
                    <img src="images/entr.png" alt="Équipe de professionnels en entreprise" loading="lazy">
                </div>
                <div class="card-body">
                    <h3>Entreprises</h3>
                    <p>Publiez vos offres de stage et d'emploi et rencontrez des profils qualifiés.</p>
                    <a href="<?= $routes['inscription'] ?>&amp;role=entreprise" class="link">Recruter sur InternLink</a>
                </div>
            </article>

            <article class="card space">
                <div class="card-img">
                    <img src="images/laur_pic.png" alt="Lauréats lançant leurs toques" loading="lazy">
                </div>
                <div class="card-body">
                    <h3>Lauréats</h3>
                    <p>Partagez votre parcours et guidez les étudiants vers leur premier poste.</p>
                    <a href="<?= $routes['inscription'] ?>&amp;role=laureat" class="link">Accompagner les étudiants</a>
                </div>
            </article>

            <article class="card space">
                <div class="card-img">
                    <img src="images/reun_coord.png" alt="Réunion de coordination InternLink" loading="lazy">
                </div>
                <div class="card-body">
                    <h3>Coordinateurs</h3>
                    <p>Validez les offres, encadrez les stages et suivez la progression de chaque étudiant.</p>
                    <a href="<?= $routes['connexion'] ?>&amp;role=coordinateur" class="link">Accéder à la coordination</a>
                </div>
            </article>

        </div>
    </div>
</section>


<!-- ============ D. POURQUOI INTERNLINK ============ -->
<section class="section section-beige" id="pourquoi">
    <div class="container why-grid">
        <div class="why-photo">
            <img src="images/prof_etud.png" alt="Échange entre un étudiant et un professionnel" loading="lazy">
        </div>
        <div>
            <h2>Pourquoi choisir InternLink ?</h2>
            <ul class="benefits">
                <li>
                    <span class="benefit-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="6.5"/><path d="M16 16l5 5"/></svg>
                    </span>
                    <div>
                        <h3>Recherche d'opportunités</h3>
                        <p>Filtrez les offres par domaine, ville et type de contrat.</p>
                    </div>
                </li>
                <li>
                    <span class="benefit-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>
                    </span>
                    <div>
                        <h3>Suivi des candidatures</h3>
                        <p>Consultez l'état de chaque candidature, de l'envoi à la réponse.</p>
                    </div>
                </li>
                <li>
                    <span class="benefit-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24"><circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c.6-3.6 3.2-5.5 6.5-5.5s5.9 1.9 6.5 5.5"/><path d="M17 5.5a3 3 0 010 6M18.5 14.8c1.7.7 2.8 2.3 3 5.2"/></svg>
                    </span>
                    <div>
                        <h3>Accompagnement par les lauréats</h3>
                        <p>Bénéficiez des conseils de diplômés qui connaissent votre filière.</p>
                    </div>
                </li>
                <li>
                    <span class="benefit-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24"><circle cx="6" cy="12" r="2.5"/><circle cx="18" cy="6" r="2.5"/><circle cx="18" cy="18" r="2.5"/><path d="M8.2 10.8l7.6-3.6M8.2 13.2l7.6 3.6"/></svg>
                    </span>
                    <div>
                        <h3>Mise en relation professionnelle</h3>
                        <p>Échangez directement avec les entreprises et développez votre réseau.</p>
                    </div>
                </li>
            </ul>
        </div>
    </div>
</section>

<!-- ============ E. STATISTIQUES (valeurs dynamiques) ============ -->
<section class="stats" aria-label="Chiffres de la plateforme">
    <div class="container stats-grid">
        <div class="stat"><span class="stat-num" data-stat="etudiants"><?= formatStat($stats['etudiants']) ?></span><span class="stat-label">Étudiants inscrits</span></div>
        <div class="stat"><span class="stat-num" data-stat="entreprises"><?= formatStat($stats['entreprises']) ?></span><span class="stat-label">Entreprises partenaires</span></div>
        <div class="stat"><span class="stat-num" data-stat="offres"><?= formatStat($stats['offres']) ?></span><span class="stat-label">Offres publiées</span></div>
        <div class="stat"><span class="stat-num" data-stat="laureats"><?= formatStat($stats['laureats']) ?></span><span class="stat-label">Lauréats mentors</span></div>
    </div>
</section>

<!-- ============ F. INSCRIPTION ============ -->
<section class="section" id="rejoindre">
    <div class="container">
        <div class="cta">
            <div class="cta-text">
                <h2>Prêt à passer à l'étape suivante ?</h2>
                <p>Créez votre compte gratuitement et choisissez votre espace : étudiant, entreprise, lauréat ou coordinateur.</p>
                <div class="hero-buttons">
                    <a href="<?= $routes['inscription'] ?>" class="btn btn-accent btn-lg">Créer un compte</a>
                    <a href="<?= $routes['connexion'] ?>" class="btn btn-outline-light btn-lg">J'ai déjà un compte</a>
                </div>
            </div>
            <div class="cta-photo">
                <img src="images/laur_pic.png" alt="Lauréats fêtant leur diplôme" loading="lazy">
            </div>
        </div>
    </div>
</section>

</main>

<!-- ============ G. FOOTER ============ -->
<footer class="footer">
    <div class="container footer-grid">
        <div class="footer-brand">
            <a class="brand brand-light" href="<?= $routes['accueil'] ?>" aria-label="InternLink – accueil">
                <span class="brand-mark" aria-hidden="true">IL</span>
                <span class="brand-name">Intern<strong>Link</strong></span>
            </a>
            <p>La plateforme de stages, d'emploi et de mise en relation professionnelle.</p>
        </div>

        <nav aria-label="Liens utiles">
            <h4>Liens utiles</h4>
            <ul>
                <li><a href="<?= $routes['offres'] ?>">Offres</a></li>
                <li><a href="<?= $routes['apropos'] ?>">À propos</a></li>
                <li><a href="<?= $routes['connexion'] ?>">Se connecter</a></li>
                <li><a href="<?= $routes['inscription'] ?>">Créer un compte</a></li>
            </ul>
        </nav>

        <div>
            <h4>Contact</h4>
            <ul>
                <li>contact@internlink.com</li>
                <li>+212 6 00 00 00 00</li>
                <li>Maroc</li>
            </ul>
        </div>

        <!-- Section « Projet universitaire » : logos officiels, non modifiés -->
        <div class="uni">
            <h4>Projet universitaire</h4>
            <div class="uni-logos">
            
                <img src="images/log_uib.png" alt="Logo Université Internationale Bleue" width="96" height="96" loading="lazy">
            </div>
            <p>Réalisé à Université Internationale Bleue.</p>
        </div>
    </div>

    <div class="container footer-bottom">
        <p>© <?= date('Y') ?> InternLink. Tous droits réservés.</p>
    </div>
    <div class="school-logos">
    <img src="images/log_uib.png" alt="Université Internationale Bleue">
</div>
</footer>

</body>
</html>