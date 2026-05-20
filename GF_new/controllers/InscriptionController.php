<?php
// controllers/InscriptionController.php
// Gère le formulaire d'inscription à une formation

require_once __DIR__ . '/../models/Formation.php';
require_once __DIR__ . '/../models/Inscription.php';

class InscriptionController {

    private Formation   $formationModel;
    private Inscription $inscriptionModel;

    public function __construct() {
        $this->formationModel   = new Formation();
        $this->inscriptionModel = new Inscription();
    }

    public function index(): void {
        $formation_id = (int)($_GET['formation_id'] ?? 0);
        if ($formation_id <= 0) {
            header('Location: index.php?page=formations');
            exit;
        }

        $formation = $this->formationModel->getById($formation_id);
        if (!$formation) {
            header('Location: index.php?page=formations');
            exit;
        }

        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nom    = trim($_POST['nom']    ?? '');
            $prenom = trim($_POST['prenom'] ?? '');
            $email  = trim($_POST['email']  ?? '');
            $tel    = trim($_POST['telephone'] ?? '');
            $pays   = trim($_POST['pays']   ?? '');
            $ville  = trim($_POST['ville']  ?? '');
            $mdp    = $_POST['mot_de_passe']   ?? '';
            $mdp2   = $_POST['confirmer_mdp']  ?? '';

            if (!$nom)    $errors[] = 'Le nom est requis.';
            if (!$prenom) $errors[] = 'Le prénom est requis.';
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Email invalide.';
            if (strlen($mdp) < 6) $errors[] = 'Mot de passe trop court (min 6 caractères).';
            if ($mdp !== $mdp2)   $errors[] = 'Les mots de passe ne correspondent pas.';

            if (empty($errors)) {
                $id = $this->inscriptionModel->create([
                    'formation_id'  => $formation_id,
                    'nom'           => $nom,
                    'prenom'        => $prenom,
                    'email'         => $email,
                    'telephone'     => $tel,
                    'pays'          => $pays,
                    'ville'         => $ville,
                    'mot_de_passe'  => $mdp,
                ]);
                header("Location: index.php?page=paiement&id=$id");
                exit;
            }
        }

        $pageTitle   = 'Inscription — ' . htmlspecialchars($formation['titre']);
        $currentPage = 'formations';
        $base        = '';

        require_once 'views/partials/header.php';
        require_once 'views/inscription.php';
        require_once 'views/partials/footer.php';
    }
}
