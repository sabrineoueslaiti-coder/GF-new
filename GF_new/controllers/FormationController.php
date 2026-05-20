<?php
// controllers/FormationController.php
// Affiche la liste des formations et le détail d'une formation

require_once __DIR__ . '/../models/Formation.php';

class FormationController {

    private Formation $model;

    public function __construct() {
        $this->model = new Formation();
    }

    /** Liste des formations avec filtre optionnel */
    public function index(): void {
        $niveau  = $_GET['niveau']  ?? '';
        $search  = $_GET['search']  ?? '';

        if (!empty($search)) {
            $formations = $this->model->search($search);
        } elseif (!empty($niveau)) {
            $formations = $this->model->getByNiveau($niveau);
        } else {
            $formations = $this->model->getAll();
        }

        $pageTitle   = 'Nos Formations';
        $currentPage = 'formations';
        $base        = '';

        require_once 'views/partials/header.php';
        require_once 'views/formations.php';
        require_once 'views/partials/footer.php';
    }

    /** Détail d'une formation */
    public function detail(): void {
        $id = (int)($_GET['id'] ?? 0);
        if ($id <= 0) {
            header('Location: index.php?page=formations');
            exit;
        }

        $formation = $this->model->getById($id);
        if (!$formation) {
            header('Location: index.php?page=formations');
            exit;
        }

        $pageTitle   = htmlspecialchars($formation['titre']);
        $currentPage = 'formations';
        $base        = '';

        require_once 'views/partials/header.php';
        require_once 'views/formation-detail.php';
        require_once 'views/partials/footer.php';
    }
}
