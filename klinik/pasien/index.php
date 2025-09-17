<?php
// Jalankan session hanya jika belum aktif
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

date_default_timezone_set('Asia/Jakarta');
$dateNow = date('d F Y');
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

            --text-dark: #333;
            --text-light: #666;
            --bg-light: #f0f5f0; /* Latar belakang hijau muda pucat */
            --white: #fff;
            --black: #000;
            --grey-light: #e9ecef; /* Abu-abu terang untuk beberapa elemen */
            --border-color: #ddd; /* Warna border umum */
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
            color: var(--primary-dark-tosca); /* Ikon dropdown mengikuti tosca gelap */
        }

        .dropdown-item:hover {
            background-color: var(--grey-light);
            color: var(--primary-color-tosca);
        }

        /* Konten Utama - Box Styling */
        .content-main {
            padding: 30px;
        }

        .info-box {
            background: var(--white); /* Latar belakang box putih */
            padding: 25px;
            margin-bottom: 30px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1); /* Bayangan lebih ringan */
            transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
            /* Border gradien tosca */
            border: 3px solid transparent; /* Border transparan sebagai dasar */
            background-clip: padding-box, border-box;
            background-origin: padding-box, border-box;
            background-image: linear-gradient(to right, var(--white), var(--white)),
                              linear-gradient(45deg, var(--primary-color-tosca), var(--primary-dark-tosca)); /* Gradien tosca untuk border */
        }

        .info-box:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 25px rgba(0, 0, 0, 0.2); /* Bayangan sedikit lebih gelap saat hover */
        }

        .info-box h2,
        .info-box h3 {
            color: var(--primary-color-tosca); /* Judul dalam box hijau tosca */
            margin-bottom: 15px;
            font-weight: 600;
        }

        .info-box p,
        .info-box ul {
            color: var(--text-dark); /* Paragraf dan daftar dalam box hitam */
            line-height: 1.8;
        }

        .info-box ul {
            padding-left: 25px;
        }

        .info-box ul li {
            margin-bottom: 8px;
        }
        
        /* Ubah warna ikon di daftar layanan */
        .info-box ul li i {
            color: var(--primary-color-tosca);
            margin-right: 5px;
        }

        .info-box a {
            color: var(--primary-dark-tosca); /* Link dalam box hijau tosca sedikit gelap */
            text-decoration: underline;
            font-weight: 500;
        }

        .info-box a:hover {
            color: var(--primary-color-tosca); /* Link hijau tosca saat hover */
        }

        /* Responsif */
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
            .info-box {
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
                    <a href="index.php" class="active">
                        <span class="icon"><i class="fa-solid fa-house"></i></span>
                        <span class="title">Home</span>
                    </a>
                </li>

                <li>
                    <a href="formulir.php">
                        <span class="icon"><i class="fa-solid fa-notes-medical"></i></span>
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
                            <li><a class="dropdown-item" href="login.php"
                                    onclick="return confirm('Yakin mau keluar ?')"><i
                                        class="fa-solid fa-right-from-bracket"></i>&ensp;&ensp;Sign Out</a></li>
                        </ul>
                    </span>
                </div>
            </div>
            <br>

            <div class="container content-main">
                <div class="info-box">
                    <h2>Selamat Datang di Klinik Loji! 👋</h2>
                    <p>Kami sangat senang Anda mengunjungi kami! Klinik Loji berkomitmen untuk menyediakan layanan
                        kesehatan terbaik yang ramah dan profesional untuk Anda dan keluarga.</p>
                </div>

                <div class="info-box">
                    <h3>Layanan Unggulan Kami 🩺</h3>
<ul>
    <li style="list-style-type: none;"><i class="fa-solid fa-stethoscope"></i> &nbsp; <strong>Pemeriksaan Kesehatan Umum</strong> : Deteksi dini dan
        penanganan komprehensif untuk berbagai kondisi kesehatan.</li>
    <li style="list-style-type: none;"><i class="fa-solid fa-tablets"></i> &nbsp; <strong>Pengobatan Penyakit Umum</strong> : Solusi efektif untuk
        keluhan umum agar Anda cepat pulih.</li>
</ul>
                </div>

                <div class="info-box">
                    <h3>Proses Pendaftaran Pasien Baru 📝</h3>
                    <p>Jika Anda adalah pasien baru, proses pendaftaran sangat mudah! Cukup klik disini <a href="formulir.php"><strong>Formulir Pendaftaran Online</strong></a> untuk mengakses Formulir Pendaftaran Online. Kami akan
                        membantu Anda melalui setiap langkahnya.</p>
                    <p>Ada pertanyaan lebih lanjut? Jangan ragu untuk menghubungi kami. Tim kami siap membantu Anda!
                    </p>
                </div>

                <div class="info-box">
                    <h3>Hubungi Kami Sekarang! 📞</h3>
                    <p>Kami siap mendengarkan dan membantu Anda. Jangan sungkan untuk menghubungi kami melalui
                        informasi di bawah ini:</p>
                    <p>
                        <strong>📧 Email</strong>: <a href="https://mail.google.com/mail/?view=cm&fs=1&to=klinikloji13@gmail.com" target="_blank">klinikloji13@gmail.com</a><br>
                       <strong>☎️ Telepon</strong>: <a href="https://wa.me/6285772627320" target="_blank">+6285772627320</a><br>
                        <strong>📍 Alamat</strong> : Jl. Raya Loji Cibarusah No.26, Cibarusah Kota, Kec. Cibarusah, Kabupaten Bekasi, Jawa Barat 17340
                    </p>
                    <p>Kami menantikan kedatangan Anda!</p>
                </div>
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
            const wrapper = document.querySelector('.wrapper'); // Pastikan wrapper ada

            toggle.onclick = function () {
                wrapper.classList.toggle('active'); // Toggle class 'active' pada wrapper
            }

            // Menambahkan kelas 'hovered' pada item navigasi yang aktif atau saat di-hover
            let list = document.querySelectorAll('.navigation li');
            function activeLink() {
                list.forEach((item) => item.classList.remove('hovered'));
                this.classList.add('hovered');
            }
            list.forEach((item) => item.addEventListener('mouseover', activeLink));

            // Jika ada item navigasi yang memiliki kelas 'active' saat dimuat, tambahkan 'hovered'
            const activeNavItem = document.querySelector('.navigation li a.active');
            if (activeNavItem) {
                activeNavItem.closest('li').classList.add('hovered');
            }
        });
    </script>
</body>

</html>