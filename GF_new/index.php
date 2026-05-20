<?php
// index.php — Point d'entrée UNIQUE (routeur)
// Toutes les URLs passent par ce fichier via ?page=xxx

// Chargement des modèles
require_once 'models/Database.php';
require_once 'models/Formation.php';
require_once 'models/Inscription.php';

// Chargement des contrôleurs
require_once 'controllers/FormationController.php';
require_once 'controllers/InscriptionController.php';
require_once 'controllers/PaiementController.php';
require_once 'controllers/CoursController.php';

// Lecture de la page demandée
$page = $_GET['page'] ?? 'home';

// ─── Routeur ───────────────────────────────────────────────
switch ($page) {

    // ── Pages publiques ──
    case 'home':
    default:
        $base = '';
        require_once 'views/partials/header.php';
        require_once 'views/home.php';
        break;

    case 'formations':
        $controller = new FormationController();
        $controller->index();
        break;

    case 'formation-detail':
        $controller = new FormationController();
        $controller->detail();
        break;

    case 'inscription':
        $controller = new InscriptionController();
        $controller->index();
        break;

    case 'paiement':
        $controller = new PaiementController();
        $controller->index();
        break;

    case 'succes':
        $id = (int)($_GET['id'] ?? 0);
        if (!$id) { header('Location: index.php'); exit; }
        $inscriptionModel = new Inscription();
        $inscription = $inscriptionModel->getById($id);
        if (!$inscription) { header('Location: index.php'); exit; }
        $base = '';
        require_once 'views/succes.php';
        break;

    // ── Espace apprenant (accès protégé par paiement) ──
    case 'espace':
        $controller = new CoursController();
        $controller->espace();
        break;

    case 'cours':
        $controller = new CoursController();
        $controller->cours();
        break;

    case 'progression':
        $controller = new CoursController();
        $controller->progression();
        break;

    case 'certificats':
        $controller = new CoursController();
        $controller->certificats();
        break;

    case 'profil':
        $controller = new CoursController();
        $controller->profil();
        break;

    // ── 404 ──
    case '404':
        http_response_code(404);
        $base = '';
        $pageTitle = 'Page introuvable';
        $currentPage = '';
        require_once 'views/partials/header.php';
        echo '<div style="text-align:center;padding:100px 20px;">
                <h1 style="font-size:80px;font-weight:900;color:#2D6DFF;">404</h1>
                <p style="font-size:20px;color:#64748b;margin:16px 0 32px;">Page introuvable.</p>
                <a href="index.php" style="background:#2D6DFF;color:#fff;padding:14px 32px;border-radius:50px;font-weight:700;">Retour à l\'accueil</a>
              </div>';
        require_once 'views/partials/footer.php';
        break;
}
