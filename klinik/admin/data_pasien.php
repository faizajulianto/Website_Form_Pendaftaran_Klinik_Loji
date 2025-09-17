<?php
// Connect to the database using PDO
// Pastikan file config.php berisi koneksi PDO dan tabel 'pasien' memiliki primary key 'id'
require_once("config.php");

// Query untuk mengambil semua data pasien
// Pastikan ada kolom 'id' sebagai Primary Key di tabel Anda.
$sql = "SELECT * FROM pasien";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$pasienData = $stmt->fetchAll(PDO::FETCH_ASSOC);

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
    <title>Admin - Data Pasien Klinik Loji</title>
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
            color: var(--primary-color-tosca); /* Ikon dropdown mengikuti tosca */
        }

        .dropdown-item:hover {
            background-color: var(--bg-light);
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

        .info-box h3 {
            color: var(--primary-color-tosca);
            margin-bottom: 15px;
            font-weight: 600;
        }
        
        .table-striped > tbody > tr:nth-of-type(odd) > * {
            --bs-table-accent-bg: #f3f3f3;
        }

        .btn-warning {
            color: white !important;
        }
        
        @media (max-width: 991px) {
            .navigation {
                left: -300px;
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
                    <a href="index.php">
                        <span class="icon"><i class="fa-solid fa-house"></i></span>
                        <span class="title">Home</span>
                    </a>
                </li>
                <li>
                    <a href="data_pasien.php" class="active">
                        <span class="icon"><i class="fa-solid fa-users"></i></span>
                        <span class="title">Data Pasien</span>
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
                <div class="text-center mb-4">
                    <h2 style="color: var(--primary-color-tosca); font-weight: 600;">Data Pasien Klinik Loji</h2>
                    <p style="color: var(--black);">Di bawah ini adalah daftar data pasien yang telah terdaftar di Klinik Loji.</p>
                </div>

                <div class="info-box">
                    <h3>Daftar Pasien</h3>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Nama Lengkap</th>
                                    <th>Tanggal Lahir</th>
                                    <th>Jenis Kelamin</th>
                                    <th>Alamat</th>
                                    <th>Nomor Telepon</th>
                                    <th>Email</th>
                                    <th>Keluhan</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($pasienData as $index => $pasien): ?>
                                <tr>
                                    <td><?= $index + 1 ?></td>
                                    <td><?= htmlspecialchars($pasien['nama_lengkap']); ?></td>
                                    <td><?= date('d F Y', strtotime($pasien['tanggal_lahir'])); ?></td>
                                    <td><?= htmlspecialchars($pasien['jenis_kelamin']); ?></td>
                                    <td><?= htmlspecialchars($pasien['alamat']); ?></td>
                                    <td><?= htmlspecialchars($pasien['nomor_telepon']); ?></td>
                                    <td><?= htmlspecialchars($pasien['email']); ?></td>
                                    <td><?= htmlspecialchars($pasien['keluhan']); ?></td>
                                    <td>
                                        <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editPasienModal"
                                            data-id="<?= $pasien['id']; // PASTIKAN ADA KOLOM id ?>"
                                            data-nama="<?= htmlspecialchars($pasien['nama_lengkap']); ?>"
                                            data-tgllahir="<?= $pasien['tanggal_lahir']; ?>"
                                            data-jeniskelamin="<?= $pasien['jenis_kelamin']; ?>"
                                            data-alamat="<?= htmlspecialchars($pasien['alamat']); ?>"
                                            data-telepon="<?= htmlspecialchars($pasien['nomor_telepon']); ?>"
                                            data-email="<?= htmlspecialchars($pasien['email']); ?>"
                                            data-keluhan="<?= htmlspecialchars($pasien['keluhan']); ?>">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </button>
                                        <a href="hapus_pasien.php?id=<?= $pasien['id']; // PASTIKAN ADA KOLOM id ?>" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
                                            <i class="fa-solid fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="editPasienModal" tabindex="-1" aria-labelledby="editPasienModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editPasienModalLabel">Edit Data Pasien</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="editForm" action="update_pasien.php" method="POST">
                        <input type="hidden" name="id" id="edit_id">
                        <div class="mb-3">
                            <label for="edit_nama_lengkap" class="form-label">Nama Lengkap</label>
                            <input type="text" class="form-control" id="edit_nama_lengkap" name="nama_lengkap" required>
                        </div>
                        <div class="mb-3">
                            <label for="edit_tanggal_lahir" class="form-label">Tanggal Lahir</label>
                            <input type="date" class="form-control" id="edit_tanggal_lahir" name="tanggal_lahir" required>
                        </div>
                        <div class="mb-3">
                            <label for="edit_jenis_kelamin" class="form-label">Jenis Kelamin</label>
                            <select class="form-select" id="edit_jenis_kelamin" name="jenis_kelamin" required>
                                <option value="Laki-laki">Laki-laki</option>
                                <option value="Perempuan">Perempuan</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="edit_alamat" class="form-label">Alamat</label>
                            <textarea class="form-control" id="edit_alamat" name="alamat" rows="3" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="edit_nomor_telepon" class="form-label">Nomor Telepon</label>
                            <input type="tel" class="form-control" id="edit_nomor_telepon" name="nomor_telepon" required>
                        </div>
                        <div class="mb-3">
                            <label for="edit_email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="edit_email" name="email" required>
                        </div>
                        <div class="mb-3">
                            <label for="edit_keluhan" class="form-label">Keluhan</label>
                            <textarea class="form-control" id="edit_keluhan" name="keluhan" rows="3" required></textarea>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" form="editForm" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </div>
        </div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4"
        crossorigin="anonymous"></script>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // --- Skrip Asli Anda untuk Toggle Menu ---
        const toggle = document.querySelector('.toggle');
        const wrapper = document.querySelector('.wrapper');

        toggle.onclick = function() {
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

        // --- PERUBAHAN 5: Skrip Baru untuk Mengisi Data ke Modal Edit ---
        const editPasienModal = document.getElementById('editPasienModal');
        if (editPasienModal) {
            editPasienModal.addEventListener('show.bs.modal', event => {
                const button = event.relatedTarget; // Tombol yang memicu modal

                // Ekstrak data dari atribut data-*
                const id = button.getAttribute('data-id');
                const nama = button.getAttribute('data-nama');
                const tglLahir = button.getAttribute('data-tgllahir');
                const jenisKelamin = button.getAttribute('data-jeniskelamin');
                const alamat = button.getAttribute('data-alamat');
                const telepon = button.getAttribute('data-telepon');
                const email = button.getAttribute('data-email');
                const keluhan = button.getAttribute('data-keluhan');

                // Dapatkan elemen-elemen form di dalam modal
                const modalTitle = editPasienModal.querySelector('.modal-title');
                const modalInputId = editPasienModal.querySelector('#edit_id');
                const modalInputNama = editPasienModal.querySelector('#edit_nama_lengkap');
                const modalInputTglLahir = editPasienModal.querySelector('#edit_tanggal_lahir');
                const modalSelectJenisKelamin = editPasienModal.querySelector('#edit_jenis_kelamin');
                const modalTextareaAlamat = editPasienModal.querySelector('#edit_alamat');
                const modalInputTelepon = editPasienModal.querySelector('#edit_nomor_telepon');
                const modalInputEmail = editPasienModal.querySelector('#edit_email');
                const modalTextareaKeluhan = editPasienModal.querySelector('#edit_keluhan');

                // Isi nilai ke dalam form
                modalTitle.textContent = `Edit Data Pasien: ${nama}`;
                modalInputId.value = id;
                modalInputNama.value = nama;
                modalInputTglLahir.value = tglLahir;
                modalSelectJenisKelamin.value = jenisKelamin;
                modalTextareaAlamat.value = alamat;
                modalInputTelepon.value = telepon;
                modalInputEmail.value = email;
                modalTextareaKeluhan.value = keluhan;
            });
        }
    });
    </script>
</body>

</html>