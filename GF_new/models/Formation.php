<?php
// models/Formation.php
// Requêtes SQL sur la table `formations`

require_once __DIR__ . '/Database.php';

class Formation {
    private PDO $pdo;

    public function __construct() {
        $this->pdo = Database::getConnexion();
    }

    /** Toutes les formations, triées par id */
    public function getAll(): array {
        return $this->pdo
            ->query('SELECT * FROM formations ORDER BY id ASC')
            ->fetchAll();
    }

    /** Formations filtrées par niveau */
    public function getByNiveau(string $niveau): array {
        $stmt = $this->pdo->prepare('SELECT * FROM formations WHERE niveau = ? ORDER BY id ASC');
        $stmt->execute([$niveau]);
        return $stmt->fetchAll();
    }

    /** Recherche par titre ou description */
    public function search(string $q): array {
        $stmt = $this->pdo->prepare(
            'SELECT * FROM formations WHERE titre LIKE ? OR description LIKE ? ORDER BY id ASC'
        );
        $like = "%$q%";
        $stmt->execute([$like, $like]);
        return $stmt->fetchAll();
    }

    /** Une formation par son id */
    public function getById(int $id): array|false {
        $stmt = $this->pdo->prepare('SELECT * FROM formations WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
}
