<?php
include("config.php");
$nama_buah = $_GET['Nama_Buah'];

        $folderGambar = "hasilUpload/"; // folder untuk menyimpan gambar
        $Gambar = str_replace(
            ' ', 
            '-', 
            strtolower(
                $_FILES
                    ['Nama_Buah']
                    [0]
            )
        );

        if (!file_exists($folderGambar)) {
                @mkdir($folderGambar, 0777);
            } else {
                move_uploaded_file(
                    $_FILES
                        ["gambar"]
                        ["tmp_name"]
                        [0], 
                        $folderGambar."/".$Gambar );
                $sql = "INSERT INTO buah(nama, gambar) 
                        VALUES ('$nama','$Gambar')";

                if (mysqli_query($server, $sql)) {
                    echo "Unggah gambar berhasil! :)";
                    header("location:config.php");
                } else {
                    echo "Error: " . $sql . "" . mysqli_error($cn);
                }
            }
?>