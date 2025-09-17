<?php
// Jalankan session hanya jika belum aktif
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

date_default_timezone_set('Asia/Jakarta');
$dateNow = date('d F Y');

// Sertakan file koneksi database
require_once 'config.php';

$message = ''; // Variabel untuk menyimpan pesan sukses/error

// Tangani pengiriman formulir
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_lengkap = $_POST['nama_lengkap'];
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $alamat = $_POST['alamat'];
    $nomor_telepon = $_POST['nomor_telepon'];
    $email = $_POST['email'];
    $keluhan = $_POST['keluhan']; // Tambahkan variabel keluhan

    try {
        // Perbarui query INSERT untuk menyertakan kolom keluhan
        $stmt = $pdo->prepare("INSERT INTO pasien (nama_lengkap, tanggal_lahir, jenis_kelamin, alamat, nomor_telepon, email, keluhan) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$nama_lengkap, $tanggal_lahir, $jenis_kelamin, $alamat, $nomor_telepon, $email, $keluhan]);
        $message = '<div class="alert alert-success mt-3" role="alert">Pendaftaran pasien berhasil!</div>';
    } catch (PDOException $e) {
        $message = '<div class="alert alert-danger mt-3" role="alert">Error: ' . $e->getMessage() . '</div>';
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Klinik Loji</title>
    <link rel="icon" type="image/png" href="logo.png">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">

    <script src="https://kit.fontawesome.com/45981806c8.js" crossorigin="anonymous"></script>

    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>

    <style>
        /* Umum */
        :root {
            --primary-tosca-gradient: linear-gradient(135deg, #2D9F77, #66BB6A); /* Hijau Tosca Gradient */
            --primary-color-tosca: #2D9F77; /* Warna dasar hijau tosca */
            --primary-dark-tosca: #258060; /* Hijau tosca yang lebih gelap untuk detail */

            --gradient-start-green: #3CB371; /* Hijau sedang (jika dibutuhkan, tapi tidak untuk sidebar lagi) */
            --gradient-end-green: #69F0AE; /* Hijau muda (jika dibutuhkan, tapi tidak untuk sidebar lagi) */

            --text-dark: #333;
            --text-light: #666;
            --bg-light: #f0f2f5;
            /* Latar belakang abu-abu muda */
            --white: #fff;
            --black: #000;
            --grey: #f5f5f5;
            --black1: #222;
            --black2: #999;
        }

        body {
            min-height: 100vh;
            overflow-x: hidden;
            font-family: 'Poppins', sans-serif;
            background-color: var(--bg-light);
        }

        .wrapper {
            position: relative;
            width: 100%;
        }

        /* Navigation (Sidebar) */
        .navigation {
            position: fixed;
            width: 300px;
            height: 100%;
            background: var(--primary-tosca-gradient); /* Sidebar jadi hijau tosca gradient */
            border-left: 10px solid #2D9F77; /* Border kiri sesuai warna awal gradient */
            transition: 0.5s;
            overflow: hidden;
            z-index: 100;
        }

        /* Saat menu ditutup (kelas 'active' ditambahkan ke wrapper) */
        .wrapper.active .navigation {
            width: 80px;
        }

        .navigation ul {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            padding-left: 0;
        }

        .navigation ul li {
            position: relative;
            width: 100%;
            list-style: none;
            border-top-left-radius: 30px;
            border-bottom-left-radius: 30px;
        }

        .navigation ul li:hover,
        .navigation ul li.hovered {
            background-color: var(--white);
        }

        .navigation ul li:nth-child(1) {
            margin-bottom: 40px;
            pointer-events: none;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding-top: 20px;
        }

        .navigation ul li:nth-child(1) .title {
            color: var(--white);
            font-size: 2rem;
            font-weight: 600;
            text-align: center;
            margin-bottom: 10px;
        }

        .navigation ul li:nth-child(1) img {
            width: 80%;
            max-width: 200px;
            border-radius: 10px;
            margin-top: 10px;
            opacity: 0.9;
        }

        /* Menyembunyikan teks saat menu ditutup */
        .wrapper.active .navigation ul li:nth-child(1) .title,
        .wrapper.active .navigation ul li:nth-child(1) img {
            display: none;
        }

        .navigation ul li a {
            position: relative;
            display: block;
            width: 100%;
            display: flex;
            text-decoration: none;
            color: var(--white);
        }

        .navigation ul li:hover a,
        .navigation ul li.hovered a {
            color: var(--primary-color-tosca); /* Warna teks menu saat hover mengikuti tosca */
        }

        .navigation ul li a .icon {
            position: relative;
            display: block;
            min-width: 60px;
            height: 60px;
            line-height: 70px;
            text-align: center;
            font-size: 1.5em;
        }

        .navigation ul li a .title {
            position: relative;
            display: block;
            padding: 0 10px;
            height: 60px;
            line-height: 60px;
            white-space: nowrap;
            overflow: hidden;
        }

        /* Efek melengkung saat hover */
        .navigation ul li.hovered::before,
        .navigation ul li.active::before {
            content: '';
            position: absolute;
            right: 0;
            top: -50px;
            width: 50px;
            height: 50px;
            background-color: transparent;
            border-radius: 50%;
            box-shadow: 35px 35px 0 10px var(--white);
            pointer-events: none;
        }

        .navigation ul li.hovered::after,
        .navigation ul li.active::after {
            content: '';
            position: absolute;
            right: 0;
            bottom: -50px;
            width: 50px;
            height: 50px;
            background-color: transparent;
            border-radius: 50%;
            box-shadow: 35px -35px 0 10px var(--white);
            pointer-events: none;
        }

        /* Main Content */
        .main {
            position: absolute;
            width: calc(100% - 300px);
            left: 300px;
            min-height: 100vh;
            background: var(--bg-light);
            transition: 0.5s;
        }

        /* Saat menu ditutup (kelas 'active' ditambahkan ke wrapper) */
        .wrapper.active .main {
            width: calc(100% - 80px);
            left: 80px;
        }

        .topbar {
            width: 100%;
            background: var(--white);
            border-bottom: 1px solid var(--border-color);
            padding: 10px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
        }

        .toggle {
            position: relative;
            width: 50px;
            height: 50px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 2.5rem;
            cursor: pointer;
            color: var(--primary-color-tosca); /* Warna toggle mengikuti tosca */
        }

        .foto {
            display: flex;
            align-items: center;
        }

        .foto .date {
            color: var(--text-light);
            font-size: 0.9em;
        }

        .foto span {
            color: var(--text-dark);
            font-size: 1em;
            margin-right: 15px;
        }

        .foto img {
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid var(--primary-color-tosca); /* Border foto mengikuti tosca */
        }

        .foto .dropdown-menu {
            right: 0;
            left: auto;
        }

        .dropdown-item {
            color: var(--text-dark);
            font-size: 0.95em;
        }

        .dropdown-item i {
            margin-right: 8px;
            color: var(--primary-color-tosca); /* Ikon dropdown mengikuti tosca */
        }

        .dropdown-item:hover {
            background-color: var(--bg-light);
            color: var(--primary-color-tosca);
        }

        /* Konten Utama - Box Styling (untuk formulir) */
        .content-main {
            padding: 30px;
        }

        .form-container {
            background: var(--white); /* Latar belakang box putih */
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
            border: 3px solid transparent; /* Border transparan sebagai dasar */
            background-clip: padding-box, border-box;
            background-origin: padding-box, border-box;
            background-image: linear-gradient(to right, var(--white), var(--white)),
                              linear-gradient(45deg, var(--primary-color-tosca), var(--primary-dark-tosca)); /* Gradien tosca untuk border */
        }

        .form-container:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 25px rgba(0, 0, 0, 0.2);
        }

        .form-container h2 {
            color: var(--primary-color-tosca); /* Judul formulir hijau tosca */
            margin-bottom: 25px;
            font-weight: 600;
            text-align: center;
        }

        .form-label {
            color: var(--primary-dark-tosca); /* Label formulir hijau tosca gelap */
            font-weight: 500;
            margin-bottom: 8px;
        }

        .form-control, .form-select {
            border: 1px solid var(--text-light);
            border-radius: 8px;
            padding: 10px 15px;
            color: var(--black); /* Input teks hitam */
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary-color-tosca);
            box-shadow: 0 0 0 0.25rem rgba(32, 178, 170, 0.25);
        }

        .btn-submit {
            background-color: var(--primary-color-tosca);
            color: var(--white);
            padding: 12px 25px;
            border-radius: 8px;
            font-weight: 600;
            border: none;
            transition: background-color 0.3s ease;
        }

        .btn-submit:hover {
            background-color: var(--primary-dark-tosca);
            color: var(--white); /* Tetap putih saat hover */
        }

        /* Responsive adjustments */
        @media (max-width: 991px) {
            .navigation {
                left: -300px;
                width: 300px;
            }
            .wrapper.active .navigation {
                left: 0;
                width: 300px;
            }
            .main {
                width: 100%;
                left: 0;
            }
            .wrapper.active .main {
                left: 300px;
                width: calc(100% - 300px);
            }
            .navigation ul li:nth-child(1) .title,
            .navigation ul li:nth-child(1) img {
                display: block;
            }
            .navigation ul li:nth-child(1) {
                padding-top: 20px;
                padding-bottom: 20px;
            }
            .form-container {
                margin-bottom: 20px;
                padding: 20px;
            }
        }

        @media (max-width: 480px) {
            .topbar {
                padding: 10px 15px;
            }
            .foto .date {
                display: none;
            }
            .foto span strong {
                font-size: 0.9em;
            }
            .toggle {
                font-size: 2em;
                width: 40px;
                height: 40px;
            }
            .navigation ul li a .icon {
                min-width: 50px;
                height: 50px;
                line-height: 55px;
                font-size: 1.3em;
            }
            .navigation ul li a .title {
                height: 50px;
                line-height: 50px;
            }
            .navigation ul li.hovered::before,
            .navigation ul li.active::before,
            .navigation ul li.hovered::after,
            .navigation ul li.active::after {
                display: none;
            }
        }
    </style>
</head>

<body>
    <div class="wrapper">
        <div class="navigation">
            <ul>
                <li style="padding-left:23px; padding-top:20px;">
                    <a href="#">
                        <span class="title">
                            <strong style="font-size: 42px;">Klinik Loji</strong>
                        </span>
                    </a>
                </li>

                <li>
                    <a href="index.php"> <span class="icon"><i class="fa-solid fa-house"></i></span>
                        <span class="title">Home</span>
                    </a>
                </li>

                <li>
                    <a href="formulir.php" class="active"> <span class="icon"><i class="fa-solid fa-notes-medical"></i></span>
                        <span class="title">Formulir Pendaftaran</span>
                    </a>
                </li>
            </ul>
        </div>

        <div class="main">
            <div class="topbar">
                <div class="toggle">
                    <ion-icon name="menu-outline"></ion-icon>
                </div>
                <div class="foto">
                    <span class="date"><strong><?= $dateNow; ?> &ensp;&ensp;</strong></span>
                    <span><strong>&ensp;&ensp;<?= isset($_SESSION["nama"]) ? $_SESSION["nama"] : "unknown"; ?></strong></span>
                    <span>
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false">
                            <img src="../assets/imgs/user.png" alt="User" width="35">
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="logout.php"
                                    onclick="return confirm('Yakin mau keluar ?')"><i
                                        class="fa-solid fa-right-from-bracket"></i>&ensp;&ensp;Sign Out</a></li>
                        </ul>
                    </span>
                </div>
            </div>
            <br>

            <div class="container content-main">
                <div class="form-container">
                    <h2>Formulir Pendaftaran Pasien Baru</h2>
                    <?= $message; // Tampilkan pesan sukses atau error ?>
                    <form action="simpan_pasien.php" method="POST">
                        <div class="mb-3">
                            <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
                            <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" required>
                        </div>
                        <div class="mb-3">
                            <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                            <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir" required>
                        </div>
                        <div class="mb-3">
                            <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
                            <select class="form-select" id="jenis_kelamin" name="jenis_kelamin" required>
                                <option value="">Pilih...</option>
                                <option value="Laki-laki">Laki-laki</option>
                                <option value="Perempuan">Perempuan</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="alamat" class="form-label">Alamat</label>
                            <textarea class="form-control" id="alamat" name="alamat" rows="3" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="nomor_telepon" class="form-label">Nomor Telepon</label>
                            <input type="tel" class="form-control" id="nomor_telepon" name="nomor_telepon" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email (Opsional)</label>
                            <input type="email" class="form-control" id="email" name="email">
                        </div>
                        <div class="mb-3">
                            <label for="keluhan" class="form-label">Keluhan Utama</label>
                            <textarea class="form-control" id="keluhan" name="keluhan" rows="4" placeholder="Jelaskan keluhan Anda secara singkat..." required></textarea>
                        </div>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-submit">Daftar Pasien Baru</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4"
        crossorigin="anonymous"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const toggle = document.querySelector('.toggle');
            const navigation = document.querySelector('.navigation');
            const main = document.querySelector('.main');
            const wrapper = document.querySelector('.wrapper');

            toggle.onclick = function () {
                wrapper.classList.toggle('active');
            }

            let list = document.querySelectorAll('.navigation li');
            function activeLink() {
                list.forEach((item) => item.classList.remove('hovered'));
                this.classList.add('hovered');
            }
            list.forEach((item) => item.addEventListener('mouseover', activeLink));

            const activeNavItem = document.querySelector('.navigation li a.active');
            if (activeNavItem) {
                activeNavItem.closest('li').classList.add('hovered');
            }
        });
    </script>
</body>

</html>