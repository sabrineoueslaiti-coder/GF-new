<?php
// controllers/PaiementController.php
// Gère la simulation de paiement

require_once __DIR__ . '/../models/Inscription.php';

class PaiementController {

    private Inscription $inscriptionModel;

    public function __construct() {
        $this->inscriptionModel = new Inscription();
    }

    public function index(): void {
        $id = (int)($_GET['id'] ?? 0);
        if (!$id) {
            header('Location: index.php?page=formations');
            exit;
        }

        $inscription = $this->inscriptionModel->getById($id);
        if (!$inscription) {
            header('Location: index.php?page=formations');
            exit;
        }

        $paid = false;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $methode = $_POST['methode'] ?? 'carte';
            $this->inscriptionModel->marquerPaye($id, $methode);
            $paid = true;
            // Recharger pour avoir les données à jour
            $inscription = $this->inscriptionModel->getById($id);
        }

        $pageTitle   = $paid ? 'Confirmation' : 'Paiement';
        $currentPage = '';
        $base        = '';

        require_once 'views/partials/header.php';
        require_once 'views/paiement.php';
        require_once 'views/partials/footer.php';
    }
}
