<?php
// Activer les erreurs (IMPORTANT en développement)
error_reporting(E_ALL);
ini_set('display_errors', 1);

class Database {

    // Paramètres de connexion
    private $host = "127.0.0.1";     // utiliser 127.0.0.1
    private $db_name = "vital_db";   // nom de la base
    private $username = "root";      // utilisateur MySQL
    private $password = "";          // mot de passe MySQL
    public $conn;

    public function getConnection() {
        $this->conn = null;

        try {
            $dsn = "mysql:host={$this->host};dbname={$this->db_name};charset=utf8mb4";
            $this->conn = new PDO(
                $dsn,
                $this->username,
                $this->password,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                ]
            );
        } catch (PDOException $exception) {
            http_response_code(500);
            echo json_encode([
                "success" => false,
                "message" => "Erreur de connexion à la base de données",
                "error"   => $exception->getMessage()
            ]);
            exit;
        }

        return $this->conn;
    }
}
