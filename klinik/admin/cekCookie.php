<?php

// Mulai sesi hanya jika belum dimulai
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Periksa apakah pengguna sudah login
if (empty($_SESSION["nama"])) {
    header("Location: login.php");
    exit(); // Selalu exit setelah redirect
}

