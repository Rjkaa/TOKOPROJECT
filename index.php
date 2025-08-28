<?php
session_start();  // Memulai session
if (!isset($_SESSION['username'])) {
    header("Location: login.php");  // Arahkan ke halaman login jika belum login
    exit();  // Pastikan tidak ada eksekusi lebih lanjut
}

include "config.php"; // Pastikan file koneksi database benar

// Cek apakah tombol "Simpan" ditekan
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['simpan'])) {
    // Capture kode_buah from the form
    $kode_buah = $_POST['tKode'] ?? ''; // <--- Added this line
    $nama_buah = $_POST['tNama'] ?? '';
    $warna = $_POST['tWarna'] ?? '';
    $jenis = $_POST['tJenis'] ?? '';
    $jual = $_POST['tJual'] ?? 0;
    $beli = $_POST['tBeli'] ?? 0;
    $stok = $_POST['tStok'] ?? 0;

    $gambarFinal = "default.png";
    if (isset($_FILES['tGambar']) && $_FILES['tGambar']['error'] == 0) {
        $folderGambar = "uploads/";
        $gambar = basename($_FILES['tGambar']['name']);
        $targetFile = $folderGambar . $gambar;

        if (!file_exists($folderGambar)) {
            mkdir($folderGambar, 0777, true);
        }

        if (move_uploaded_file($_FILES['tGambar']['tmp_name'], $targetFile)) {
            $gambarFinal = $gambar;
        }
    }

    // Prepare statement to include kode_buah
    $stmt = mysqli_prepare($koneksi, "INSERT INTO buah (kode_buah, nama_buah, warna_buah, jenis, jual, beli, stok, gambar)
                                      VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    // Bind parameters, note 'i' for kode_buah (integer)
    mysqli_stmt_bind_param($stmt, "isssiiss", $kode_buah, $nama_buah, $warna, $jenis, $jual, $beli, $stok, $gambarFinal); // <--- Changed 'isssiiss' and added $kode_buah

    $simpan_data = mysqli_stmt_execute($stmt);

    if ($simpan_data) {
        echo "<script>alert('Berhasil menambahkan buah!');</script>";
        echo "<meta http-equiv='refresh' content='0'>";
    } else {
        // You might want to log or display mysqli_error($koneksi) for debugging
        echo "<script>alert('Gagal menambahkan buah! Pastikan Kode Buah unik.');</script>";
    }

    mysqli_stmt_close($stmt);
}

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

include "config.php";
if (isset($_GET['kode'])) {
    $kode_buah = $_GET['kode']; 

    // Hapus gambar terkait jika ada
    $queryGambar = mysqli_query($koneksi, "SELECT gambar FROM buah WHERE kode_buah = '$kode_buah'");
    $dataGambar = mysqli_fetch_assoc($queryGambar);
    if ($dataGambar && $dataGambar['gambar'] != "default.png") {
        unlink("uploads/" . $dataGambar['gambar']); // Hapus file gambar
    }

    // Hapus data dari database
    $hapus = mysqli_query($koneksi, "DELETE FROM buah WHERE kode_buah = '$kode_buah'");

    if ($hapus) {
        echo "<script>alert('Data buah berhasil dihapus!'); window.location.href = 'index.php';</script>"; // Fixed redirect
    } else {
        echo "<script>alert('Gagal menghapus data!');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Buah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
<style>
    body {
        background: linear-gradient(to right, #0f0c29, #302b63, #24243e);
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        color: #fff;
        padding: 20px;
    }

    h2, h3 {
        text-align: center;
        color: #ffffff;
        text-shadow: 0 0 10px #9d4edd;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 30px;
        background-color: rgba(0, 0, 0, 0.3);
        box-shadow: 0 0 10px rgba(157, 78, 221, 0.6);
        border-radius: 10px;
        overflow: hidden;
    }

    table th, table td {
        border: 1px solid rgba(255, 255, 255, 0.2);
        padding: 10px;
        text-align: center;
        color: #f0e6ff;
    }

    table th {
        background-color: rgba(93, 12, 255, 0.4);
    }

    .form-control {
        background-color: #1e1e2f;
        color: #fff;
        border: 1px solid #6a0dad;
        border-radius: 5px;
    }

    input[type="submit"] {
        background-color: #6a0dad;
        color: white;
        border: none;
        padding: 10px 20px;
        font-weight: bold;
        border-radius: 5px;
        cursor: pointer;
        transition: 0.3s;
    }

    input[type="submit"]:hover {
        background-color: #9d4edd;
    }

    a {
        color: #00ffff;
        text-decoration: none;
        transition: 0.3s;
    }

    a:hover {
        color: #ff80ff;
        text-shadow: 0 0 5px #ff80ff;
    }

    .logout h3 {
        color: #a0a0ff;
    }

    .btn-hapus, .btn-ubah {
        background-color: #6610f2;
        padding: 5px 10px;
        border-radius: 5px;
        color: #fff;
        text-decoration: none;
        transition: 0.3s;
    }

    .btn-hapus:hover, .btn-ubah:hover {
        background-color: #9d4edd;
        box-shadow: 0 0 10px #c77dff;
    }

    input[type="text"], input[type="number"], input[type="file"] {
        width: 100%;
    }

    img {
        border: 2px solid #9d4edd;
        border-radius: 8px;
    }

    #searchInput {
        margin-top: 20px;
        border: 1px solid #9d4edd;
        border-radius: 5px;
        background-color: #1e1e2f;
        color: #fff;
    }
    .btn-action {
    background-color: #3700b3;
    color: white;
    padding: 6px 12px;
    border-radius: 5px;
    text-decoration: none;
    font-weight: bold;
    display: inline-block;
    transition: 0.3s ease-in-out;
}

.btn-action:hover {
    background-color: #9d4edd;
    box-shadow: 0 0 8px #c77dff;
    color: #fff;
}

</style>

</head>
<body background-image: url('https://www.transparenttextures.com/patterns/stardust.png');
background-size: contain;
>

    <div class="container">
        <div class="logout">
            <h3>Hi, <b><?php echo $_SESSION['username']; ?></b> | <a href="profile.php">Lihat Profil</a></h3>
        </div>
        <h2>Manajemen Data Buah</h2>
        <center>
        <form action="" method="post" enctype="multipart/form-data">
            <table border="1">
                <tr><td>Kode</td><td><input type="number" name="tKode" class="form-control" required></td></tr>
                <tr><td>Nama Buah</td><td><input type="text" name="tNama" class="form-control" required></td></tr>
                <tr><td>Warna</td><td><input type="text" name="tWarna" class="form-control" required></td></tr>
                <tr><td>Jenis</td><td><input type="text" name="tJenis" class="form-control" required></td></tr>
                <tr><td>Harga Jual</td><td><input type="number" name="tJual" class="form-control" required></td></tr>
                <tr><td>Harga Beli</td><td><input type="number" name="tBeli" class="form-control" required></td></tr>
                <tr><td>Stok</td><td><input type="number" name="tStok" class="form-control" required></td></tr>
                <tr><td colspan="2"><input type="submit" name="simpan" value="Simpan"></td></tr>
            </table>
        </form>
    </br>
        <a href="terjual.php">Jajan</a>
        </center>
        <input type="text" id="searchInput" placeholder="Cari Buah..." style="width: 100%; padding: 10px; margin-top: 20px;">

        <table class="table" border="1" id="buahTable">
            <thead>
                <style>
                    tr {text-align: center;}
                </style>
                <tr>
                    <th class="col">Kode Buah</th>
                    <th class="col">Nama Buah</th>
                    <th class="col">Warna</th>
                    <th class="col">Jenis</th>
                    <th class="col">Harga Jual</th>
                    <th class="col">Harga Beli</th>
                    <th class="col">Stok</th>
                    <th class="col" colspan="7">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = mysqli_query($koneksi, "SELECT * FROM buah");
                while ($data = mysqli_fetch_array($sql)) {

                ?>
                <tr class="buah-item">
                    <td class="">
                        <?php echo $data['kode_buah']; ?>
                    </td>
                    <td class="">
                        <?php echo $data['nama_buah']; ?>
                    </td>
                    <td class="">
                        <?php echo $data['warna_buah']; ?>
                    </td>
                    <td class="">
                        <?php echo $data['jenis']; ?>
                    </td>
                    <td class="">
                        <?php echo $data['jual']; ?>
                    </td>
                    <td class="">
                        <?php echo $data['beli']; ?>
                    </td>
                    <td class="">
                        <?php echo $data['stok']; ?>
                    </td>
                    <td class=""><a href="?kode=<?php echo urlencode($data['kode_buah']); ?>" class="btn-hapus">Hapus</a></td>
                    <td class=""><a href="barang-ubah.php?kode=<?php echo urldecode($data['kode_buah']); ?>" class="btn-ubah">Ubah</a></td>
                    <td><a href="tambah_stok.php?kode_buah=<?php echo urlencode($data['kode_buah'])?>">Tambah</a></td>
                    <td><a href="barcode.php?kode=<?php echo urlencode($data['kode_buah']); ?>">Barcode</a></td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
<script>
    $(document).ready(function() {
        // Live Search
        $('#searchInput').keyup(function() {
            var searchQuery = $(this).val();
            $.ajax({
                url: 'search.php',
                type: 'GET',
                data: { query: searchQuery },
                success: function(response) {
                    $('#buahTable tbody').html(response);
                }
            });
        });
    });
</script>

</body>
</html>