<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $kode_buah = $_POST['kode_buah'];
    $jumlah_beli = $_POST['jumlah'];

    // Ambil stok buah
    $query = mysqli_query($koneksi, "SELECT stok FROM buah WHERE kode_buah = '$kode_buah'");
    $data = mysqli_fetch_assoc($query);

    if (!$data) {
        echo "<script>alert('Kode buah tidak ditemukan!'); window.location.href = 'terjual.php';</script>";
        exit;
    }

    $stok = $data['stok'];

    if ($jumlah_beli > $stok) {
        echo "<script>
            alert('Stok tidak mencukupi!');
            window.location.href = 'terjual.php';
        </script>";
        exit;
    }

    // Konfirmasi transaksi
    echo "
    <script>
        if (confirm('Yakin ingin beli buah ini dan kurangi stok?')) {
            window.location.href = 'struk.php?kode=$kode_buah&jumlah=$jumlah_beli';
        } else {
            alert('Transaksi dibatalkan.');
            window.location.href = 'index.php';
        }j                                                                                                            
    </script>";
    exit;
}

// Proses insert dari konfirmasi
if (isset($_GET['aksi']) && $_GET['aksi'] == 'proses') {
    $kode_buah = $_GET['kode'];
    $jumlah_beli = $_GET['jumlah'];
    $idjual = uniqid('J');

    $query = mysqli_query($koneksi, "INSERT INTO jual (idjual, kode_buah, jumlah) VALUES ('$idjual', '$kode_buah', $jumlah_beli)");

    if ($query) {
        echo "<script>alert('Transaksi berhasil!'); window.location.href = 'index.php';</script>";
    } else {
        echo "<script>alert('Gagal menyimpan transaksi!'); window.location.href = 'index.php';</script>";
    }

    exit;
}

// Siapkan data buah untuk JavaScript
$buahData = [];
$result = mysqli_query($koneksi, "SELECT * FROM buah");
while ($row = mysqli_fetch_assoc($result)) {
    $buahData[$row['kode_buah']] = [
        'nama' => $row['nama_buah'],
        'harga' => $row['jual'],
        'stok' => $row['stok']
    ];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Transaksi Penjualan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to bottom, #0f2027, #203a43, #2c5364);
            color: white;
            font-family: 'Segoe UI', sans-serif;
            padding: 40px 0;
        }

        .container {
            max-width: 500px;
            background: rgba(255, 255, 255, 0.05);
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 0 20px rgba(0,191,255,0.4);
        }

        label {
            font-weight: bold;
            margin-top: 10px;
        }

        input[type="number"],
        input[type="text"] {
            border-radius: 10px;
            border: none;
            padding: 10px;
            width: 100%;
        }

        input[readonly] {
            background-color: #222;
            color: #fff;
        }

        button {
            background: linear-gradient(45deg, #8e44ad, #3498db);
            border: none;
            color: white;
            padding: 10px 25px;
            border-radius: 30px;
            margin-top: 20px;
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
        }

        h2 {
            margin-bottom: 25px;
            text-align: center;
        }
    </style>
</head>
<body>
<div class="container">
    <a href="index.php">Kembali</a>
    <h2><b>~ Transaksi ~</b></h2>
    <form method="POST">
        <div class="mb-3">
            <label for="kode_buah">Kode Buah:</label>
            <input type="text" name="kode_buah" id="kode_buah" required autocomplete="off">
        </div>
        <div class="mb-3">
            <label for="nama_buah">Nama Buah:</label>
            <input type="text" name="nama_buah" id="nama_buah" readonly>
        </div>
        <div class="mb-3">
            <label for="harga_buah">Harga Buah:</label>
            <input type="text" name="harga_buah" id="harga_buah" readonly>
        </div>
        <div class="mb-3">
            <label for="stok_buah">Stok Tersedia:</label>
            <input type="text" name="stok_buah" id="stok_buah" readonly>
        </div>
        <div class="mb-3">
            <label for="jumlah">Jumlah Beli:</label>
            <input type="number" name="jumlah" min="1" required>
        </div>
        <button type="submit">Beli</button>
    </form>
</div>

<script>
    const buahData = <?php echo json_encode($buahData); ?>;

    document.getElementById("kode_buah").addEventListener("input", function () {
        const kode = this.value.trim();
        if (buahData[kode]) {
            document.getElementById("nama_buah").value = buahData[kode]['nama'];
            document.getElementById("harga_buah").value = buahData[kode]['harga'];
            document.getElementById("stok_buah").value = buahData[kode]['stok'];
        } else {
            document.getElementById("nama_buah").value = '';
            document.getElementById("harga_buah").value = '';
            document.getElementById("stok_buah").value = '';
        }
    });
</script>
</body>
</html>
