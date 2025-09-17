<?php
require_once("config.php");

$query = "SELECT id, nama_lengkap, tanggal_lahir, jenis_kelamin, alamat, nomor_telepon, email, keluhan FROM pasien";

$stmt = $pdo->query($query);
$hasilData = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pasien - Klinik Loji</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://kit.fontawesome.com/45981806c8.js" crossorigin="anonymous"></script>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f0f2f5;
            padding-top: 20px;
        }
        .container {
            background-color: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
            margin-top: 30px;
        }
        h1 {
            color: #20B2AA; /* Hijau Tosca */
            margin-bottom: 30px;
            font-weight: 600;
        }
        .table {
            margin-top: 20px;
            border-radius: 8px;
            overflow: hidden; /* Untuk memastikan border-radius bekerja pada seluruh tabel */
        }
        .table th {
            background-color: #20B2AA; /* Warna header tosca */
            color: white;
            padding: 12px 15px;
            vertical-align: middle;
        }
        .table td {
            vertical-align: middle;
            padding: 12px 15px;
            color: #333; /* Warna teks gelap */
        }
        .table tbody tr:nth-child(even) {
            background-color: #f8f9fa; /* Warna selang-seling */
        }
        .table tbody tr:hover {
            background-color: #e0f7fa; /* Efek hover tosca muda */
        }
    </style>
</head>
<body>

<div class="container">
    <h1 class="text-center">DATA PASIEN</h1> <br>

    <div class="row justify-content-center">
        <div class="col-xl-12">
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th scope="col">No</th>
                            <th scope="col">Nama Lengkap</th>
                            <th scope="col">Tanggal Lahir</th>
                            <th scope="col">Jenis Kelamin</th>
                            <th #scope="col">Alamat</th>
                            <th scope="col">Nomor Telepon</th>
                            <th scope="col">Email</th>
                            <th scope="col">Keluhan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; ?>
                        <?php foreach ($hasilData as $data) : ?>
                            <tr>
                                <th scope="row"> <?= $i++ ?>. </th>
                                <td><?= htmlspecialchars($data['nama_lengkap']) ?></td>
                                <td><?= htmlspecialchars($data['tanggal_lahir']) ?></td>
                                <td><?= htmlspecialchars($data['jenis_kelamin']) ?></td>
                                <td><?= htmlspecialchars($data['alamat']) ?></td>
                                <td><?= htmlspecialchars($data['nomor_telepon']) ?></td>
                                <td><?= htmlspecialchars($data['email']) ?></td>
                                <td><?= htmlspecialchars($data['keluhan']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
// require_once("footer.php"); // Jika footer.php ada dan relevan, biarkan
?>