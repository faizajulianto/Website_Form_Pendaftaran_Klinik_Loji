<?php
// config.php
// Konfigurasi koneksi database

$db_host = 'localhost'; // Host database Anda (biasanya localhost)
$db_name = 'klinik'; // Ubah ini: Nama database Anda adalah 'klinik'
$db_user = 'root'; // Username database Anda (biasanya root untuk localhost)
$db_pass = ''; // Password database Anda (biasanya kosong untuk localhost)

try {
    $pdo = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8mb4", $db_user, $db_pass);
    // Set the PDO error mode to exception for better error handling
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // Set default fetch mode to associative array
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    // echo "Koneksi database berhasil!"; // Anda bisa menghapus baris ini setelah memastikan koneksi berhasil
} catch (PDOException $e) {
    die("Koneksi database gagal: " . $e->getMessage());
}
?>