<?php
// update_pasien.php

// 1. Sertakan file koneksi database
require_once("config.php");

// 2. Periksa apakah request adalah POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 3. Ambil semua data dari form
    // Menggunakan 'id' agar sesuai dengan nama input pada form HTML
    $id = filter_input(INPUT_POST, 'id', FILTER_SANITIZE_NUMBER_INT); 
    $nama_lengkap = filter_input(INPUT_POST, 'nama_lengkap', FILTER_SANITIZE_STRING);
    $tanggal_lahir = filter_input(INPUT_POST, 'tanggal_lahir', FILTER_SANITIZE_STRING);
    $jenis_kelamin = filter_input(INPUT_POST, 'jenis_kelamin', FILTER_SANITIZE_STRING);
    $alamat = filter_input(INPUT_POST, 'alamat', FILTER_SANITIZE_STRING);
    $nomor_telepon = filter_input(INPUT_POST, 'nomor_telepon', FILTER_SANITIZE_STRING);
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $keluhan = filter_input(INPUT_POST, 'keluhan', FILTER_SANITIZE_STRING);

    // Validasi sederhana, pastikan ID dan email valid
    if (!$id || !$email) {
        die("Data tidak valid atau ID pasien tidak ditemukan. Silakan coba lagi.");
    }

    try {
        // 4. Siapkan query SQL UPDATE
        // Gunakan nama kolom 'id' pada klausa WHERE
        $sql = "UPDATE pasien 
                SET nama_lengkap = :nama_lengkap, 
                    tanggal_lahir = :tanggal_lahir, 
                    jenis_kelamin = :jenis_kelamin, 
                    alamat = :alamat, 
                    nomor_telepon = :nomor_telepon, 
                    email = :email, 
                    keluhan = :keluhan 
                WHERE id = :id";

        $stmt = $pdo->prepare($sql);

        // 5. Bind parameter ke query
        $stmt->bindParam(':nama_lengkap', $nama_lengkap);
        $stmt->bindParam(':tanggal_lahir', $tanggal_lahir);
        $stmt->bindParam(':jenis_kelamin', $jenis_kelamin);
        $stmt->bindParam(':alamat', $alamat);
        $stmt->bindParam(':nomor_telepon', $nomor_telepon);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':keluhan', $keluhan);
        // Bind parameter :id
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);

        // 6. Eksekusi query
        $stmt->execute();

        // 7. Redirect kembali ke halaman data_pasien.php setelah berhasil
        // Ini memberikan feedback visual bahwa data telah berhasil diperbarui
        header("Location: data_pasien.php?status=updated");
        exit();

    } catch (PDOException $e) {
        // Tangani jika terjadi error koneksi atau query
        die("ERROR: Tidak dapat menyimpan data. " . $e->getMessage());
    }

} else {
    // Jika halaman diakses secara langsung (bukan via POST), kembalikan ke halaman utama
    header("Location: data_pasien.php");
    exit();
}
?>