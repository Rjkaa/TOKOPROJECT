<?php
session_start();
include 'config.php';

$username = $_POST['username'];
$password = $_POST['password'];

$stmt = $koneksi->prepare("SELECT * FROM user WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    if (password_verify($password, $row['password'])) {
        $_SESSION['username'] = $username;
        header("Location: index.php");
        exit;
    } else {
        // Password salah
        echo "<script>
                alert('Password salah.');
                window.location.href = 'login.php';
              </script>";
        exit;
    }
} else {
    // Akun tidak ditemukan
    echo "<script>
            alert('Akun tidak ditemukan.');
            window.location.href = 'login.php';
          </script>";
    exit;
}
?>

