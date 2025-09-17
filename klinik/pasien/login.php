<?php
// Pastikan sesi dimulai di awal setiap halaman yang menggunakan sesi
session_start();

// --- SOLUSI UNTUK MASALAH JALUR FILE ---
// Asumsi:
// login.php berada di C:\xampp\htdocs\klinik\pasien\
// database.php (atau config.php) berada di C:\xampp\htdocs\klinik\assets\db\
// Jadi, kita perlu naik satu direktori (..) dari 'pasien/' ke 'klinik/',
// lalu masuk ke 'assets/db/'
require_once(__DIR__ . "/../assets/db/database.php");

// Pastikan variabel koneksi database ada (misal: $koneksinya)
// Ini tergantung pada isi file database.php Anda.

$textError = ""; // Variabel untuk menyimpan pesan error login

// Tangani pengiriman formulir jika metode adalah POST
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Escape string untuk mencegah SQL Injection (penting!)
    // Pastikan $koneksinya adalah objek koneksi MySQLi yang valid
    $username = mysqli_real_escape_string($koneksinya, $_POST["username"]);
    $password = mysqli_real_escape_string($koneksinya, $_POST["password"]);

    // Ambil data user dari tabel 'user' berdasarkan username
    $query = "SELECT id, nama, role, password FROM user WHERE username = '$username'";
    $result = mysqli_query($koneksinya, $query);

    // Periksa apakah query berhasil dan ada baris yang ditemukan
    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);

        // Verifikasi password menggunakan password_verify()
        // Ini adalah cara yang aman jika password di database disimpan dengan password_hash()
        if (password_verify($password, $row["password"])) {
            // Set session variables setelah login berhasil
            $_SESSION["id"] = $row["id"];
            $_SESSION["nama"] = $row["nama"];
            $_SESSION["role"] = $row["role"];

            // Set cookie "ingat saya" jika checkbox dicentang
            if (isset($_POST["simpan"]) && $_POST["simpan"] == "on") { // Pastikan nilai checkbox adalah 'on' atau sesuai
                // Cookie akan berlaku selama 1 jam (3600 detik)
                setcookie('login_username', $username, time() + 3600, "/");
                setcookie('login_id', $row["id"], time() + 3600, "/");
                // Anda mungkin tidak ingin menyimpan password di cookie,
                // tapi token yang aman bisa dipertimbangkan untuk fitur "remember me" yang lebih kuat.
            }

            // Redirect ke halaman sesuai dengan peran (role) pengguna
            if ($row["role"] === "admin") {
                header("Location: ../admin/index.php"); // Naik satu folder ke root, lalu ke admin
            } elseif ($row["role"] === "pasien") {
                header("Location: ../pasien/index.php"); // Naik satu folder ke root, lalu ke pasien
            } else {
                // Default redirect jika role tidak dikenali
                header("Location: ../index.php");
            }
            exit; // Penting untuk menghentikan eksekusi script setelah redirect
        } else {
            // Pesan error jika password salah
            $textError = "Password salah. Silakan coba lagi.";
        }
    } else {
        // Pesan error jika username tidak ditemukan
        $textError = "Username tidak ditemukan!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Klinik Loji</title>
    <link rel="icon" href="assets/imgs/logo.png" type="image/png">
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">

    <style>
        /* Variabel CSS untuk skema warna */
        :root {
            --primary-color: #2D9F77; /* Hijau Tosca utama */
            --secondary-color: #4DB6AC; /* Hijau lebih terang */
            --background-gradient: linear-gradient(135deg, #2D9F77, #66BB6A); /* Hijau Tosca Gradient */
            --text-dark: #333;
            --text-light: #555;
            --border-color: #E0E0E0;
            --error-color: #FF4B5C; /* Warna merah untuk error */
            --white: #fff;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: var(--background-gradient);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            overflow: auto;
        }

        .container {
            background-color: var(--white);
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            max-width: 900px;
            width: 95%;
            padding: 30px;
            display: flex;
            align-items: center;
            flex-wrap: wrap;
        }

        .content {
            display: flex;
            flex-direction: row;
            width: 100%;
        }

        .aside {
            flex: 1;
            padding: 20px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            background-color: var(--white);
            border-radius: 10px;
            border: 2px solid var(--primary-color);
        }

        .aside img {
            max-width: 90%;
            height: auto;
            border-radius: 8px;
        }

        .aside .logo-klinik {
            width: 50px;
            margin-bottom: 10px;
        }

        .aside p strong {
            font-size: 2.2rem;
            color: var(--primary-color);
            margin-top: 10px;
        }

        .formnya {
            flex: 1;
            padding: 20px;
        }

        .login-header {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 25px;
        }

        .login-header img {
            width: 35px;
            height: auto;
            margin-right: 10px;
        }

        .formnya h5 {
            font-size: 1.6rem;
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 0;
        }

        .formulir {
            margin-bottom: 15px;
        }

        .formulir label {
            display: block;
            margin-bottom: 5px;
            color: var(--text-light);
        }

        .inputForm {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            font-size: 0.95rem;
            color: var(--text-dark);
            transition: all 0.3s ease;
        }

        .inputForm::placeholder {
            color: #b0b0b0;
        }

        .inputForm:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(45,159,119, 0.2);
        }

        .error-message {
            color: var(--error-color);
            font-size: 0.85rem;
            margin-top: 5px;
            text-align: center;
        }

        .login {
            background-color: var(--primary-color);
            color: var(--white);
            padding: 10px 25px;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.2s ease;
            width: 100%;
            margin-top: 15px;
            letter-spacing: 1px;
        }

        .login:hover {
            background-color: var(--secondary-color);
            transform: translateY(-2px);
        }

        .login:active {
            transform: translateY(0);
        }

        .text-center span {
            color: var(--text-light);
            font-size: 0.9rem;
        }

        .text-center a {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
            font-size: 0.9rem;
        }

        .text-center a:hover {
            color: var(--secondary-color);
        }

/* Media Queries untuk Responsivitas */
@media (max-width: 768px) {
    .content {
        flex-direction: column; /* Mengubah tata letak menjadi kolom */
    }

    .aside {
        margin-bottom: 25px; /* Sedikit mengurangi margin bawah untuk aside */
        padding: 20px; /* Mengurangi padding aside untuk membuatnya lebih ringkas */
        border: none; /* MENGHILANGKAN BORDER UNTUK ASIDE PADA LAYAR INI */
        border-radius: 0; /* Menghilangkan border-radius jika ada */
        background-color: transparent; /* Menghilangkan background putih */
    }

    .aside p strong {
        display: none; /* MENGHILANGKAN JUDUL "KLINIK LOJI" */
    }

    .container {
        padding: 30px; /* Menyesuaikan padding container agar tidak terlalu full */
        width: 85%; /* Mengatur lebar container agar tidak terlalu lebar */
        max-width: 500px; /* Mengurangi max-width untuk kontrol lebih baik di layar menengah */
        margin-top: 30px; /* Menambah margin atas agar ada sisa background */
        margin-bottom: 30px; /* Menambah margin bawah agar ada sisa background */
        /* Pastikan 'body' memiliki 'display: flex' dan 'align-items: center' untuk centering */
    }

    .aside img {
        max-width: 70%; /* Mengurangi ukuran gambar ilustrasi agar lebih kecil */
    }

    .formnya h5 {
        font-size: 1.8rem; /* Menyesuaikan ukuran font untuk judul login */
    }

    .login-header img {
        width: 28px; /* Mengurangi ukuran logo di header login */
        margin-right: 7px;
    }
}

@media (max-width: 480px) {
    .container {
        padding: 20px; /* Lebih kecil lagi paddingnya */
        width: 90%; /* Lebar lebih besar untuk layar yang sangat kecil */
        margin-top: 20px; /* Menambah margin atas agar ada sisa background */
        margin-bottom: 20px; /* Menambah margin bawah agar ada sisa background */
    }

    .aside {
        margin-bottom: 20px; /* Mengurangi margin bawah lagi */
        padding: 15px; /* Padding aside lebih kecil */
        border: none; /* MENGHILANGKAN BORDER UNTUK ASIDE PADA LAYAR INI */
        border-radius: 0; /* Menghilangkan border-radius jika ada */
        background-color: transparent; /* Menghilangkan background putih */
    }

    .aside p strong {
        display: none; /* MENGHILANGKAN JUDUL "KLINIK LOJI" */
    }

    .aside img {
        max-width: 60%; /* Mengurangi ukuran gambar ilustrasi secara signifikan */
    }

    .formnya h5 {
        font-size: 1.1rem; /* Ukuran font lebih kecil */
    }

    .login-header img {
        width: 22px; /* Ukuran logo lebih kecil */
        margin-right: 4px;
    }

    .inputForm {
        padding: 7px 9px; /* Padding input lebih kecil */
        font-size: 0.8rem;
    }

    .login {
        padding: 7px 12px; /* Padding tombol login lebih kecil */
        font-size: 0.85rem;
        margin-top: 10px; /* Mengurangi margin atas tombol */
    }

    .text-center span, .text-center a {
        font-size: 0.75rem; /* Ukuran font teks dan tautan lebih kecil */
    }
}
    </style>
</head>
<body>
    <div class="container">
        <div class="row content">
            <aside class="col-md-6 mb-3 aside">
                <p><strong>Klinik Loji</strong></p>
                
                <img src="logo.png" alt="Klinik Illustration" class="img-fluid" style="max-width: 74%;">
            </aside>

            <div class="col-md-6 formnya">
                <div class="login-header">
                    
                    <img src="logo.png" alt="Logo">
                    <h5><strong>Login Akun Anda</strong></h5>
                </div>

                <form action="" method="POST">
                    <div class="formulir">
                        <label for="username">Username</label>
                        <input type="text" name="username" class="inputForm" placeholder="Masukkan Username Anda" required>
                    </div>
                    <div class="formulir">
                        <label for="password">Password</label>
                        <input type="password" name="password" class="inputForm" placeholder="Masukkan Password Anda" required>
                    </div>
                    <?php if (!empty($textError)): ?>
                        <p class="error-message"><?= htmlspecialchars($textError); ?></p>
                    <?php endif; ?>
                    <div class="mb-2">
                        <input type="checkbox" id="simpan" name="simpan">
                        <label for="simpan" class="form-label">Ingat saya</label>
                    </div>

                    <center><button type="submit" value="login" class="login">L O G I N</button></center>

                    <div class="text-center mt-3">
                        <span>Belum punya akun?</span> <a href="register.php"><strong>Daftar di sini</strong></a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct" crossorigin="anonymous"></script>
</body>
</html>