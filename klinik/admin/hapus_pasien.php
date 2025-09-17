<?php
// hapus_pasien.php

// 1. Sertakan file koneksi database
require_once("config.php");

// 2. Periksa apakah parameter 'id' ada di URL
if (isset($_GET['id'])) {
    
    // 3. Ambil ID dari URL dan lakukan sanitasi
    $id_pasien = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_NUMBER_INT);

    if (!$id_pasien) {
        die("ID Pasien tidak valid.");
    }

    try {
        // 4. Siapkan query SQL DELETE
        $sql = "DELETE FROM pasien WHERE id_pasien = :id_pasien";
        $stmt = $pdo->prepare($sql);

        // 5. Bind parameter ID ke query
        $stmt->bindParam(':id_pasien', $id_pasien, PDO::PARAM_INT);

        // 6. Eksekusi query
        $stmt->execute();

        // 7. Redirect kembali ke halaman data_pasien.php setelah berhasil
        header("Location: data_pasien.php");
        exit();

    } catch (PDOException $e) {
        // Tangani jika terjadi error
        die("ERROR: Tidak dapat menghapus data. " . $e->getMessage());
    }

} else {
    // Jika halaman diakses tanpa parameter 'id', redirect
    header("Location: data_pasien.php");
    exit();
}
?>