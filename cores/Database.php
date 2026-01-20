<?php
// cores/Database.php

class Database {
    // Pastikan nama database SAMA PERSIS dengan di SQLYog
    private $host = "localhost";
    private $db_name = "db_inventory_ukk"; 
    private $username = "root";
    private $password = ""; // Di XAMPP default biasanya kosong
    public $conn;

    public function connect() {
        $this->conn = null;

        try {
            // Menggunakan PDO (Standard PHP Modern)
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name,
                $this->username,
                $this->password
            );
            // Setting agar error database kelihatan
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $e) {
            echo "Connection Error: " . $e->getMessage();
        }

        return $this->conn;
    }
}
?>