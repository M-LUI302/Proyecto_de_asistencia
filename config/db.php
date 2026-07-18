<?php
class Database {
    private $host = "localhost";
    private $db_name = "bd_asistencia";
    private $username = "root";
    private $password = "";
    private $puerto = "3306";
    public $conn;

    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";port=" . $this->puerto . ";dbname=" . $this->db_name . ";charset=utf8mb4",
                $this->username, $this->password,
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
            );
        } catch(PDOException $e) { die("Error BD: " . $e->getMessage()); }
        return $this->conn;
    }
}
?>