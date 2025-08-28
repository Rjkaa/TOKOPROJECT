<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div class="box">
<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
?>

<h2>Halo, <?php echo $_SESSION['username']; ?>!</h2>
<a href="logout.php">Logout</a> |
<a href="index.php">Kembali</a>

    </div>
       <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: radial-gradient(circle at top, #0f2027, #203a43, #2c5364);
            color: #fff;
            text-align: center;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .box {
            background: rgba(255, 255, 255, 0.05);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 0 20px rgba(0, 191, 255, 0.5);
        }
        h2 {
            margin-bottom: 20px;
            font-size: 24px;
        }
        a {
            color: #fff;
            text-decoration: none;
            background: linear-gradient(45deg, #8e44ad, #3498db);
            padding: 10px 20px;
            border-radius: 30px;
            margin: 5px;
            display: inline-block;
            transition: 0.3s ease-in-out;
        }
        a:hover {
            transform: scale(1.1);
            background: linear-gradient(45deg, #e74c3c, #8e44ad);
        }
    </style>

</body>
</html>
