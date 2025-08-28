<?php
session_start();
include 'config.php';
date_default_timezone_set("Asia/Jakarta");

// Cek apakah user sudah login
if (!isset($_SESSION['username'])) {
    echo "<script>alert('Harus login dulu!'); window.location.href = 'login.php';</script>";
    exit;
}

// Cek apakah parameter tersedia
if (!isset($_GET['kode']) || !isset($_GET['jumlah'])) {
    echo "<script>alert('Data tidak lengkap!'); window.location.href = 'terjual.php';</script>";
    exit;
}

$username = $_SESSION['username'];
$kode_buah = intval($_GET['kode']); // hindari SQL injection
$jumlah_beli = intval($_GET['jumlah']);

// Ambil data buah dari database
$query = mysqli_query($koneksi, "SELECT * FROM buah WHERE kode_buah = '$kode_buah'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    echo "<script>alert('Buah tidak ditemukan!'); window.location.href = 'terjual.php';</script>";
    exit;
}

$nama_buah = $data['nama_buah'];
$harga = $data['jual'];
$total = $harga * $jumlah_beli;
$waktu = date("d-m-Y H:i:s");
$idjual = uniqid('J'); // generate ID unik

// Simpan transaksi ke tabel jual
mysqli_query($koneksi, "INSERT INTO jual (id_jual, kode_buah, jumlah) VALUES ('$idjual', '$kode_buah', $jumlah_beli)")
    or die("Gagal simpan ke tabel jual: " . mysqli_error($koneksi));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk Pembelian</title>
    <style>
        body {
            background: radial-gradient(ellipse at center, #1b2735 0%, #090a0f 100%);
            font-family: 'Orbitron', sans-serif;
            color: #fff;
            margin: 0;
            padding: 40px 20px;
        }

        .container {
            max-width: 400px;
            margin: auto;
            background-color: rgba(255, 255, 255, 0.06);
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 0 25px rgba(0, 255, 255, 0.2);
            text-align: center;
        }

        .struk {
            margin-bottom: 20px;
        }

        .line {
            border-top: 1px dashed #ccc;
            margin: 10px 0;
        }

        .center {
            text-align: center;
        }

        .item-row {
            display: flex;
            justify-content: space-between;
            margin: 5px 0;
        }

        .btn-container {
            margin-top: 20px;
        }

        button, .btn {
            background: linear-gradient(45deg, #00bcd4, #8e24aa);
            border: none;
            padding: 10px 25px;
            color: white;
            font-weight: bold;
            border-radius: 25px;
            cursor: pointer;
            margin: 5px;
            transition: 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        button:hover, .btn:hover {
            background: linear-gradient(45deg, #ff4081, #7c4dff);
            transform: scale(1.05);
        }

        img {
            margin-top: 15px;
            background: white;
            padding: 5px;
            border-radius: 5px;
        }

        @media print {
            .btn-container {
                display: none;
            }
            body {
                background: white;
                color: black;
            }
            .container {
                box-shadow: none;
                background: white;
                color: black;
                font-family: 'Courier New', monospace;
            }
        }
    </style>
</head>
<body>
    <div class='container'>
        <div class="struk">
            <div class="center">
                <strong>TOKO BUAH</strong><br>
                Wikrama 1 Garut<br>
            </div>

            <div class="line"></div>

            <div class="item-row"><span>Tanggal</span><span><?= $waktu ?></span></div>
            <div class="item-row"><span>Kasir</span><span><?= htmlspecialchars($username) ?></span></div>

            <div class="line"></div>

            <div class="item-row"><span><?= $nama_buah ?></span><span>Rp<?= number_format($harga, 0, ',', '.') ?></span></div>
            <div class="item-row"><span>x<?= $jumlah_beli ?></span><span>Rp<?= number_format($total, 0, ',', '.') ?></span></div>

            <div class="line"></div>

            <div class="item-row"><strong>Total Bayar</strong><strong>Rp<?= number_format($total, 0, ',', '.') ?></strong></div>

            <div class="line"></div>

            <div class="center">~~ Terima Kasih ~~</div>
        </div>

        <div class="center" style="margin-top: 15px;">
            <img src="https://bwipjs-api.metafloor.com/?bcid=code128&text=<?= urlencode($data['kode_buah']) ?>&scale=2&height=10&includetext" alt="Barcode">
            <div style="margin-top: 5px;">ID: <?= $idjual ?></div>
        </div>

        <div class="btn-container">
            <button onclick="window.print()">Cetak Struk</button>
            <a href="index.php" class="btn">Kembali</a>
        </div>
    </div>
</body>
</html>
