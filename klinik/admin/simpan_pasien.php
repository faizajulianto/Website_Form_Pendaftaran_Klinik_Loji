<?php
require_once("config.php"); // koneksi PDO

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama_lengkap'];
    $tgl = $_POST['tanggal_lahir'];
    $jk = $_POST['jenis_kelamin'];
    $alamat = $_POST['alamat'];
    $telepon = $_POST['nomor_telepon'];
    $email = $_POST['email'];
    $keluhan = $_POST['keluhan'];

    // Insert ke database
    $sql = "INSERT INTO pasien (nama_lengkap, tanggal_lahir, jenis_kelamin, alamat, nomor_telepon, email, keluhan) 
            VALUES (:nama, :tgl, :jk, :alamat, :telepon, :email, :keluhan)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':nama' => $nama,
        ':tgl' => $tgl,
        ':jk' => $jk,
        ':alamat' => $alamat,
        ':telepon' => $telepon,
        ':email' => $email,
        ':keluhan' => $keluhan
    ]);

    echo "<script>alert('Pasien berhasil didaftarkan'); window.location='dataPasien.php';</script>";
}
?>
