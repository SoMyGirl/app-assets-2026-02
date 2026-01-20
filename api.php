<?php
// api.php - VERSI MODULAR (Clean Code)
session_start();
header("Content-Type: application/json");

// 1. Panggil Core Classes
require_once 'cores/Database.php';
require_once 'cores/Auth.php';

// 2. Inisialisasi Database
$db_obj = new Database();
$conn = $db_obj->connect();

// 3. Inisialisasi Auth (Kirim koneksi database ke Auth)
$auth = new Auth($conn);

// 4. Ambil Request
$action = isset($_GET['action']) ? $_GET['action'] : '';
$json_input = file_get_contents('php://input');
$request = json_decode($json_input, true);

switch ($action) {
    
    // --- LOGIN (Memakai Class Auth) ---
    case 'login':
        $username = $request['username'];
        $password = $request['password'];

        // Panggil fungsi cek_login dari Auth.php
        $data_user = $auth->cek_login($username, $password);

        if ($data_user) {
            // Jika data ditemukan, simpan sesi
            $_SESSION['user_login'] = true;
            $_SESSION['nama'] = $data_user['nama_lengkap'];
            echo json_encode(['status' => 'sukses', 'pesan' => 'Login Berhasil!']);
        } else {
            echo json_encode(['status' => 'gagal', 'pesan' => 'Username atau Password Salah']);
        }
        break;

    // --- LOGOUT ---
    case 'logout':
        session_destroy();
        echo json_encode(['status' => 'sukses']);
        break;

    // --- READ BARANG ---
    case 'get_items':
        if (!isset($_SESSION['user_login'])) { echo json_encode([]); exit; }
        
        // (Opsional: Logika barang juga bisa dipindah ke cores/Barang.php nanti)
        $sql = "SELECT * FROM barang ORDER BY id DESC";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
        break;

    // --- CREATE BARANG ---
    case 'add_item':
        if (!isset($_SESSION['user_login'])) { exit; }

        $kode = "BRG-" . rand(1000, 9999);
        $sql = "INSERT INTO barang (kode_barang, nama_barang, stok, kategori) VALUES (:k, :n, :s, :kat)";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':k', $kode);
        $stmt->bindParam(':n', $request['nama_barang']);
        $stmt->bindParam(':s', $request['stok']);
        $stmt->bindParam(':kat', $request['kategori']);
        
        if($stmt->execute()) {
            echo json_encode(['status' => 'sukses']);
        } else {
            echo json_encode(['status' => 'gagal']);
        }
        break;

    default:
        echo json_encode(['status' => 'error']);
        break;
}
?>