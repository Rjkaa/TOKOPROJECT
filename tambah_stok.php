<?php
include 'config.php';

// Tangkap kode_buah dari URL
if (!isset($_GET['kode_buah'])) {
    echo "Kode buah tidak ditemukan.";
    exit;
}

$kode_buah = $_GET['kode_buah'];

// Cek data buah
$query = mysqli_query($koneksi, "SELECT * FROM buah WHERE kode_buah = '$kode_buah'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    echo "Data buah tidak ditemukan.";
    exit;
}
?>

<div class="container">
    <a href="index.php">Kembali</a>
    <center>
<h2>Tambah Stok untuk <?= htmlspecialchars($data['nama_buah']) ?></h2>

<form action="" method="post">
    <input type="hidden" name="kode_buah" value="<?= $kode_buah ?>">
    <label>Jumlah Tambah: </label>
    <input type="number" name="jumlah" required min="1">
    <button type="submit" name="submit">Tambah</button>
</form>
    </center>
</div>
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: radial-gradient(circle at top, #0f2027, #203a43, #2c5364);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }
        .container {
            background: rgba(255, 255, 255, 0.05);
            padding: 30px 40px;
            border-radius: 15px;
            box-shadow: 0 0 20px rgba(0, 191, 255, 0.5);
            text-align: center;
            width: 400px;
        }
        h2 {
            margin-bottom: 20px;
        }
        input[type="number"] {
            padding: 10px;
            width: 100%;
            margin: 10px 0 20px 0;
            border: none;
            border-radius: 5px;
            outline: none;
        }
        button {
            background: linear-gradient(45deg, #8e44ad, #3498db);
            border: none;
            padding: 10px 20px;
            color: #fff;
            border-radius: 25px;
            cursor: pointer;
            transition: 0.3s;
        }
        button:hover {
            background: linear-gradient(45deg, #e74c3c, #8e44ad);
            transform: scale(1.05);
        }
        a {
            display: inline-block;
            margin-bottom: 20px;
            color: #fff;
            text-decoration: none;
            background: linear-gradient(45deg, #16a085, #27ae60);
            padding: 8px 15px;
            border-radius: 25px;
            transition: 0.3s;
        }
        a:hover {
            background: linear-gradient(45deg, #c0392b, #8e44ad);
        }
    </style>
<?php
if (isset($_POST['submit'])) {
    $jumlah = intval($_POST['jumlah']);
    $kode_buah = $_POST['kode_buah'];
    $idbeli = uniqid('BL');

    // Tambah ke tabel beli
    $insert = mysqli_query($koneksi, "INSERT INTO beli (idbeli, kode_buah, jumlah) VALUES ('$idbeli', '$kode_buah', $jumlah)");

    if ($insert) {
    header("Location: index.php");
    exit; // ← WAJIB tambah ini
}
}
?>