<?php
// models/Inscription.php
// Requêtes SQL sur la table `inscriptions`

require_once __DIR__ . '/Database.php';

class Inscription {
    private PDO $pdo;

    public function __construct() {
        $this->pdo = Database::getConnexion();
    }

    /** Créer une nouvelle inscription, retourne l'id inséré */
    public function create(array $data): int {
        $stmt = $this->pdo->prepare(
            'INSERT INTO inscriptions
             (formation_id, nom, prenom, email, telephone, pays, ville, mot_de_passe, date_inscription)
             VALUES (?,?,?,?,?,?,?,?,NOW())'
        );
        $stmt->execute([
            $data['formation_id'],
            $data['nom'],
            $data['prenom'],
            $data['email'],
            $data['telephone'] ?? '',
            $data['pays']      ?? '',
            $data['ville']     ?? '',
            password_hash($data['mot_de_passe'], PASSWORD_BCRYPT),
        ]);
        return (int) $this->pdo->lastInsertId();
    }

    /** Récupérer une inscription par son id */
    public function getById(int $id): array|false {
        $stmt = $this->pdo->prepare(
            'SELECT i.*, f.titre, f.prix, f.duree, f.rythme, f.mode
             FROM inscriptions i
             JOIN formations f ON i.formation_id = f.id
             WHERE i.id = ?'
        );
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    /** Récupérer toutes les inscriptions payées d'un apprenant (par email) */
    public function getFormationsByEmail(string $email): array {
        $stmt = $this->pdo->prepare(
            'SELECT i.*, f.titre, f.description, f.prix, f.duree, f.niveau, f.rythme, f.mode
             FROM inscriptions i
             JOIN formations f ON i.formation_id = f.id
             WHERE i.email = ? AND i.statut_paiement = "payé"
             ORDER BY i.date_inscription DESC'
        );
        $stmt->execute([$email]);
        return $stmt->fetchAll();
    }

    /** Marquer une inscription comme payée */
    public function marquerPaye(int $id, string $methode): bool {
        $stmt = $this->pdo->prepare(
            'UPDATE inscriptions
             SET statut_paiement = "payé", methode_paiement = ?, date_paiement = NOW()
             WHERE id = ?'
        );
        return $stmt->execute([$methode, $id]);
    }

    /** Mettre à jour le profil d'un apprenant */
    public function updateProfil(int $id, array $data): bool {
        $stmt = $this->pdo->prepare(
            'UPDATE inscriptions
             SET prenom=?, nom=?, email=?, telephone=?, pays=?, ville=?
             WHERE id=?'
        );
        return $stmt->execute([
            $data['prenom'], $data['nom'], $data['email'],
            $data['telephone'], $data['pays'], $data['ville'],
            $id
        ]);
    }

    /** Changer le mot de passe */
    public function updatePassword(int $id, string $newPassword): bool {
        $stmt = $this->pdo->prepare(
            'UPDATE inscriptions SET mot_de_passe = ? WHERE id = ?'
        );
        return $stmt->execute([password_hash($newPassword, PASSWORD_BCRYPT), $id]);
    }

    /** Récupérer apprenant par id (sans join) */
    public function getApprenantById(int $id): array|false {
        $stmt = $this->pdo->prepare('SELECT * FROM inscriptions WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
}
