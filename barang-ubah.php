<?php
session_start(); // Start session to check for login status
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

include "config.php";

// Ensure 'kode' is set in the URL for fetching initial data
if (!isset($_GET['kode'])) {
    echo "<script>alert('Kode buah tidak ditemukan!'); window.location.href = 'index.php';</script>";
    exit();
}

// Sanitize the input from GET to prevent SQL injection for initial data fetch
$kode_buah = mysqli_real_escape_string($koneksi, $_GET['kode']);

// Fetch existing data for the form
$sql = mysqli_query($koneksi, "SELECT * FROM buah WHERE kode_buah='$kode_buah'");
$data = mysqli_fetch_array($sql);

// If no data found, redirect
if (!$data) {
    echo "<script>alert('Data buah tidak ditemukan!'); window.location.href = 'index.php';</script>";
    exit();
}

// Handle form submission for updating data
if (isset($_POST['proses'])) {
    // Prepare variables for updated data, sanitizing them
    $kode_buah = mysqli_real_escape_string($koneksi, $_POST['kode_buah']);
    $nama_buah = mysqli_real_escape_string($koneksi, $_POST['nama_buah']);
    $warna = mysqli_real_escape_string($koneksi, $_POST['warna']);
    $jenis = mysqli_real_escape_string($koneksi, $_POST['jenis']);
    $harga_jual = mysqli_real_escape_string($koneksi, $_POST['jual']);
    $harga_beli = mysqli_real_escape_string($koneksi, $_POST['beli']);
    $stok = mysqli_real_escape_string($koneksi, $_POST['stok']);

    $gambarFinal = $data['gambar']; // Assume existing image by default

    // Check if a new image is uploaded
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
        $folderGambar = "uploads/";
        $gambar = basename($_FILES['gambar']['name']);
        $targetFile = $folderGambar . $gambar;

        // Create uploads directory if it doesn't exist
        if (!file_exists($folderGambar)) {
            mkdir($folderGambar, 0777, true);
        }

        // Attempt to move the uploaded file
        if (move_uploaded_file($_FILES['gambar']['tmp_name'], $targetFile)) {
            $gambarFinal = $gambar;
            // Optionally, delete the old image if it's not 'default.png'
            if ($data['gambar'] != "default.png" && file_exists($folderGambar . $data['gambar'])) {
                unlink($folderGambar . $data['gambar']);
            }
        }
    }


    // Prepared statement to update the data
    // The WHERE clause still uses the original code to ensure the correct row is updated.
    $stmt = mysqli_prepare($koneksi, "UPDATE buah SET kode_buah=?, nama_buah=?, warna_buah=?, jenis=?, jual=?, beli=?, stok=?, gambar=? WHERE kode_buah=?");
$kode_buah_lama = mysqli_real_escape_string($koneksi, $_GET['kode']);
mysqli_stmt_bind_param($stmt, "isssiiisi", $kode_buah, $nama_buah, $warna, $jenis, $harga_jual, $harga_beli, $stok, $gambarFinal, $kode_buah_lama);
    $update_success = mysqli_stmt_execute($stmt);
    if ($update_success) {
    echo "<script>window.location.href = 'index.php';</script>";
    exit;
} else {
    echo "<script>alert('Gagal mengubah data buah. Error: " . mysqli_error($koneksi) . "');</script>";
}
    mysqli_stmt_close($stmt);
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Data Buah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
   <style>
    body {
        margin: 0;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: radial-gradient(ellipse at bottom, #1b2735 0%, #090a0f 100%);
        color: #fff;
        overflow: hidden;
        height: 100vh;
    }

    .stars, .twinkling {
        position: fixed;
        top: 0; left: 0;
        width: 100%;
        height: 100%;
        display: block;
        z-index: 0;
    }

    .stars {
        background: url('https://raw.githubusercontent.com/VincentGarreau/particles.js/master/demo/img/stars.png') repeat;
        animation: moveStars 200s linear infinite;
    }

    .twinkling {
        background: url('https://raw.githubusercontent.com/VincentGarreau/particles.js/master/demo/img/twinkling.png') repeat;
        animation: moveTwinkling 100s linear infinite;
    }

    @keyframes moveStars {
        from { background-position: 0 0; }
        to { background-position: -10000px 5000px; }
    }

    @keyframes moveTwinkling {
        from { background-position: 0 0; }
        to { background-position: 10000px 0; }
    }

    .container {
        z-index: 1;
        position: relative;
        background: rgba(0, 0, 0, 0.6);
        padding: 30px;
        border-radius: 15px;
        margin-top: 50px;
        box-shadow: 0 0 20px rgba(255, 255, 255, 0.2);
    }

    h3 {
        text-align: center;
        color: #f0f0f0;
        margin-bottom: 20px;
    }

    table {
        width: 100%;
    }

    td {
        padding: 10px;
        vertical-align: middle;
    }

    input[type="text"],
    input[type="number"],
    input[type="file"] {
        width: 100%;
        padding: 8px;
        border: none;
        border-radius: 8px;
        background-color: #2a2a40;
        color: #fff;
    }

    input[type="submit"] {
        padding: 10px 20px;
        background-color: #6c5ce7;
        color: white;
        border: none;
        border-radius: 8px;
        transition: background-color 0.3s ease;
    }

    input[type="submit"]:hover {
        background-color: #a29bfe;
    }

    img {
        border: 2px solid #fff;
        border-radius: 8px;
    }
</style>

</head>
<body>
       <div class="stars"></div>
    <div class="twinkling"></div>
    <div class="container">
        <h3>Ubah Data Buah</h3>

        <form method="POST" action="" onsubmit="return confirmUpdate();" enctype="multipart/form-data">
            <table>
                <tr>
                    <td>Kode Buah</td>
                    <td><input type="number" name="kode_buah" value="<?php echo htmlspecialchars($data['kode_buah']); ?>" required></td>
                </tr>
                <tr>
                    <td>Nama Buah</td>
                    <td><input type="text" name="nama_buah" value="<?php echo htmlspecialchars($data['nama_buah']); ?>" required></td>
                </tr>
                <tr>
                    <td>Warna Buah</td>
                    <td><input type="text" name="warna" value="<?php echo htmlspecialchars($data['warna_buah']); ?>" required></td>
                </tr>
                <tr>
                    <td>Jenis Buah</td>
                    <td><input type="text" name="jenis" value="<?php echo htmlspecialchars($data['jenis']); ?>" required></td>
                </tr>
                <tr>
                    <td>Harga Jual</td>
                    <td><input type="number" name="jual" value="<?php echo htmlspecialchars($data['jual']); ?>" required></td>
                </tr>
                <tr>
                    <td>Harga Beli</td>
                    <td><input type="number" name="beli" value="<?php echo htmlspecialchars($data['beli']); ?>" required></td>
                </tr>
                <tr>
                    <td>Stok</td>
                    <td><input type="number" name="stok" value="<?php echo htmlspecialchars($data['stok']); ?>" required></td>
                </tr>
                <tr>
                    <td>Gambar Saat Ini</td>
                    <td><img src="uploads/<?php echo htmlspecialchars($data['gambar']); ?>" alt="Gambar Buah" width="100"></td>
                </tr>
                <tr>
                    <td>Ganti Gambar</td>
                    <td><input type="file" name="gambar"></td>
                </tr>
                <tr>
                    <td></td>
                    <td><input type="submit" name="proses" value="Ubah"></td>
                </tr>
            </table>
        </form>
    </div>
    <script>
function confirmUpdate() {
    let yakin = confirm("Apakah Anda yakin ingin mengubah data buah ini?");
    if (!yakin) {
        window.location.href = 'index.php'; // kalau batal, kembali
        return false;
    }
    return true; // lanjut kirim form
}
</script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>