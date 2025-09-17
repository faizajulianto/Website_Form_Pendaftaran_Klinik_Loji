<?php
require_once(__DIR__ . "/../assets/db/database.php");

$textError = "";
$textSuccess = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if ($koneksinya) {
        $nama = mysqli_real_escape_string($koneksinya, $_POST["nama"]);
        $username = mysqli_real_escape_string($koneksinya, $_POST["username"]);
        $password = password_hash(mysqli_real_escape_string($koneksinya, $_POST["password"]), PASSWORD_DEFAULT);
        $role = $_POST["role"];

        // Validasi role
        if ($role !== "admin" && $role !== "pasien") {
            $textError = "Role tidak valid.";
        } else {
            // Cek apakah username sudah digunakan
            $checkQuery = "SELECT username FROM user WHERE username = '$username'";
            $checkResult = mysqli_query($koneksinya, $checkQuery);

            if (mysqli_num_rows($checkResult) > 0) {
                $textError = "Username sudah digunakan, silakan pilih username lain.";
            } else {
                $insertQuery = "INSERT INTO user (nama, username, password, role) VALUES ('$nama', '$username', '$password', '$role')";
                if (mysqli_query($koneksinya, $insertQuery)) {
                    $textSuccess = "Akun berhasil didaftarkan! Silakan login.";
                } else {
                    $textError = "Terjadi kesalahan pada server. Silakan coba lagi.";
                }
            }
        }
    } else {
        $textError = "Koneksi ke database gagal.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Klinik Loji</title>
<link rel="icon" href="assets/imgs/logo.png" type="image/png">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">

    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        /* Palet Warna
           Hijau Tosca Utama: #2D9F77
           Hijau Tosca Gelap (Hover): #4DB6AC
           Background Gradient: #2D9F77 -> #66BB6A
           Teks Utama: #333
           Teks Sekunder: #666
           Border Input: #ced4da
        */
        
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #2D9F77, #66BB6A); /* Background Hijau Tosca Gradient */
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .register-card {
            background-color: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
            max-width: 500px;
            width: 100%;
        }

        .card-header-custom {
            text-align: center;
            padding-bottom: 0;
            border-bottom: none;
        }

        .card-header-custom h3 {
            font-weight: 600;
            color: #333;
        }

        .card-header-custom p {
            color: #666;
            font-size: 0.9rem;
        }

        .form-control, .form-select {
            height: 50px;
            border-radius: 10px;
            border: 1px solid #ced4da;
            padding-left: 45px; /* Ruang untuk ikon */
            transition: border-color 0.3s, box-shadow 0.3s;
            margin-left: 10px; /* Menambahkan jarak antara ikon dan input */
        }

        .form-control:focus, .form-select:focus {
            border-color: #2D9F77; /* Hijau Tosca */
            box-shadow: 0 0 0 0.25rem rgba(45, 159, 119, 0.25); /* Warna Hijau Tosca */
        }
        
        .input-group-text {
            background-color: transparent;
            border: none;
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            z-index: 10;
            color: #aaa;
        }
        
        .input-group {
            position: relative;
        }

        .btn-register {
            background-color: #2D9F77; /* Hijau Tosca */
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-weight: 600;
            color: white; /* Warna tulisan tombol menjadi putih */
            transition: background-color 0.3s;
        }

        .btn-register:hover {
            background-color: #4DB6AC; /* Hijau lebih terang untuk hover */
        }
        
        .login-link a {
            color: #2D9F77;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s;
        }
        
        .login-link a:hover {
            color: #4DB6AC;
            text-decoration: underline;
        }
        
        /* Kustomisasi Alert */
        .alert {
            border-radius: 10px;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <div class="register-card p-4 p-md-5">
        <div class="card-header-custom mb-4">
            <h3>Buat Akun Baru</h3>
            <p>Selamat datang di Klinik Loji</p>
        </div>

        <?php if (!empty($textError)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($textError) ?></div>
        <?php endif; ?>

        <?php if (!empty($textSuccess)): ?>
            <div class="alert alert-success"><?= htmlspecialchars($textSuccess) ?></div>
        <?php endif; ?>

        <form action="" method="POST">
            <div class="mb-3 input-group">
                <span class="input-group-text"><i class="fas fa-user"></i></span>
                <input type="text" name="nama" class="form-control" placeholder="Nama Lengkap" required>
            </div>

            <div class="mb-3 input-group">
                <span class="input-group-text"><i class="fas fa-at"></i></span>
                <input type="text" name="username" class="form-control" placeholder="Username" required>
            </div>

            <div class="mb-3 input-group">
                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                <input type="password" name="password" class="form-control" placeholder="Password" required>
            </div>

            <div class="mb-4 input-group">
                 <span class="input-group-text"><i class="fas fa-user-tag"></i></span>
                <select name="role" class="form-select" required>
                    <option value="" disabled selected>-- Daftar Sebagai --</option>
                    <option value="pasien">Pasien</option>
                    <option value="admin">Admin</option>
                </select>
            </div>

            <button type="submit" class="btn-register w-100">Daftar Akun</button>

            <div class="text-center mt-4 login-link">
                <span>Sudah punya akun? <a href="login.php">Login di sini</a></span>
            </div>
        </form>
    </div>
</body>
</html>
