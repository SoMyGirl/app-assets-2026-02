<?php
// cores/Auth.php

class Auth {
    private $db;

    // Saat class ini dipanggil, dia minta koneksi database
    public function __construct($db_conn) {
        $this->db = $db_conn;
    }

    // Fungsi untuk memvalidasi login
    public function cek_login($username, $password) {
        // Enkripsi password inputan
        $pass_hash = md5($password);

        // Siapkan Query
        $sql = "SELECT * FROM users WHERE username = :u AND password = :p";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':u', $username);
        $stmt->bindParam(':p', $pass_hash);
        
        // Eksekusi
        $stmt->execute();

        // Kembalikan datanya (Array user jika ada, False jika tidak ada)
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>