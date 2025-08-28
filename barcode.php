<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

include "config.php"; // pastikan koneksi database sudah disiapkan

$kode = $_GET['kode'] ?? '';

$nama_buah = "Tidak Ditemukan";

if ($kode != '') {
    $stmt = mysqli_prepare($koneksi, "SELECT nama_buah FROM buah WHERE kode_buah = ?");
    mysqli_stmt_bind_param($stmt, "s", $kode);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $nama_buah_db);
    if (mysqli_stmt_fetch($stmt)) {
        $nama_buah = $nama_buah_db;
    }
    mysqli_stmt_close($stmt);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Barcode Buah</title>
        <style>
        body {
            background:rgb(54, 68, 90);
            font-family: 'Nunito', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
        }

        .container {
            background: white;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
            text-align: center;
            width: 90%;
            max-width: 450px;
        }

        h2 {
            color: #333;
        }

        img {
            margin-top: 20px;
            background: #fff;
            padding: 10px;
            border-radius: 8px;
            box-shadow: 0 0 8px rgba(0,0,0,0.05);
        }

        a {
            display: inline-block;
            margin-top: 25px;
            padding: 10px 20px;
            text-decoration: none;
            color: white;
            background: #007bff;
            border-radius: 8px;
            transition: 0.3s;
        }

        a:hover {
            background: #0056b3;
        }

        @media print {
            a {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <center>
    <h2>Barcode untuk: <?php echo htmlspecialchars($nama_buah); ?></h2>
    <img src="https://bwipjs-api.metafloor.com/?bcid=code128&text=<?php echo urlencode($kode); ?>&scale=2&height=10&includetext" alt="Barcode">
    <br>
    <br>
    <a href="index.php">Kembali ke Daftar Buah</a>
        </center>
    </div>
</body>
</html>
