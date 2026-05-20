<?php
// controllers/CoursController.php
// Prépare les données pour l'espace apprenant, cours, progression, certificats et profil

require_once __DIR__ . '/../models/Database.php';
require_once __DIR__ . '/../models/Inscription.php';

class CoursController {

    private Inscription $inscriptionModel;

    public function __construct() {
        $this->inscriptionModel = new Inscription();
    }

    private function getApprenant(): array {
        $id = (int)($_GET['inscription_id'] ?? 0);
        if ($id > 0) {
            $user = $this->inscriptionModel->getApprenantById($id);
        } else {
            $pdo  = Database::getConnexion();
            $user = $pdo->query('SELECT * FROM inscriptions ORDER BY date_inscription DESC LIMIT 1')->fetch();
        }
        if (!$user) { header('Location: index.php?page=formations'); exit; }
        return $user;
    }

    public function espace(): void {
        $user           = $this->getApprenant();
        $mes_formations = $this->inscriptionModel->getFormationsByEmail($user['email']);
        $pageTitle      = 'Mon Espace';
        require_once 'views/espace.php';
    }

    public function cours(): void {
        $user       = $this->getApprenant();
        $formations = $this->inscriptionModel->getFormationsByEmail($user['email']);
        $pageTitle  = 'Mes Cours';
        require_once 'views/cours.php';
    }

    public function progression(): void {
        $user       = $this->getApprenant();
        $formations = $this->inscriptionModel->getFormationsByEmail($user['email']);
        $pageTitle  = 'Ma Progression';
        require_once 'views/progression.php';
    }

    public function certificats(): void {
        $user       = $this->getApprenant();
        $formations = $this->inscriptionModel->getFormationsByEmail($user['email']);
        $pageTitle  = 'Mes Certificats';
        require_once 'views/certificats.php';
    }

    public function profil(): void {
        $user    = $this->getApprenant();
        $errors  = [];
        $success = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $prenom = trim($_POST['prenom'] ?? '');
            $nom    = trim($_POST['nom']    ?? '');
            $email  = trim($_POST['email']  ?? '');

            if (!$prenom) $errors[] = 'Le prénom est requis.';
            if (!$nom)    $errors[] = 'Le nom est requis.';
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Email invalide.';

            $mdp_new  = $_POST['mdp_nouveau']   ?? '';
            $mdp_conf = $_POST['mdp_confirmer'] ?? '';
            $mdp_cur  = $_POST['mdp_actuel']    ?? '';

            if ($mdp_new) {
                if (!password_verify($mdp_cur, $user['mot_de_passe'])) {
                    $errors[] = 'Mot de passe actuel incorrect.';
                } elseif (strlen($mdp_new) < 6) {
                    $errors[] = 'Nouveau mot de passe trop court.';
                } elseif ($mdp_new !== $mdp_conf) {
                    $errors[] = 'Les nouveaux mots de passe ne correspondent pas.';
                }
            }

            if (empty($errors)) {
                $this->inscriptionModel->updateProfil($user['id'], [
                    'prenom'    => $prenom, 'nom' => $nom, 'email' => $email,
                    'telephone' => trim($_POST['telephone'] ?? ''),
                    'pays'      => trim($_POST['pays']      ?? ''),
                    'ville'     => trim($_POST['ville']     ?? ''),
                ]);
                if ($mdp_new) $this->inscriptionModel->updatePassword($user['id'], $mdp_new);
                $user    = $this->inscriptionModel->getApprenantById($user['id']);
                $success = 'Profil mis à jour avec succès.';
            }
        }

        $pageTitle = 'Mon Profil';
        require_once 'views/profil.php';
    }
}
