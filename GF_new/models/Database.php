<?php
// models/Database.php
// Connexion PDO singleton — une seule instance pour toute la requête

class Database {
    private static ?PDO $instance = null;

    public static function getConnexion(): PDO {
        if (self::$instance === null) {
            $host   = 'localhost';
            $dbname = 'gestion_formations';
            $user   = 'root';
            $pass   = '';

            try {
                self::$instance = new PDO(
                    "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
                    $user,
                    $pass,
                    [
                        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                        PDO::ATTR_EMULATE_PREPARES   => false,
                    ]
                );
            } catch (PDOException $e) {
                die('Erreur de connexion : ' . $e->getMessage());
            }
        }

        return self::$instance;
    }

    // Empêcher l'instanciation directe
    private function __construct() {}
}
