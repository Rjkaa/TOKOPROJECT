<?php
include "config.php"; 
$searchQuery = isset($_GET['query']) ? mysqli_real_escape_string($koneksi, $_GET['query']) : '';

$sql = "SELECT * FROM buah WHERE nama_buah LIKE '%$searchQuery%' OR warna_buah LIKE '%$searchQuery%' OR jenis LIKE '%$searchQuery%'";
$result = mysqli_query($koneksi, $sql);

while ($data = mysqli_fetch_array($result)) {
    echo "<tr>";
    echo "<td>{$data['kode_buah']}</td>";
    echo "<td>{$data['nama_buah']}</td>";
    echo "<td>{$data['warna_buah']}</td>";
    echo "<td>{$data['jenis']}</td>";
    echo "<td>{$data['harga_jual']}</td>";
    echo "<td>{$data['harga_beli']}</td>";
    echo "<td>{$data['stok']}</td>";
    echo "<td><img src='uploads/{$data['gambar']}' alt='Gambar Buah' width='50'></td>";
    echo "<td><a href='?kode={$data['kode_buah']}' class='btn-hapus'>Hapus</a></td>";
    echo "<td><a href='barang-ubah.php?kode={$data['kode_buah']}' class='btn-ubah'>Ubah</a></td>";
    echo "</tr>";
}
?>