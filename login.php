<?php
 session_start();
 if(isset($_SESSION['username'])) {
 header("Location: index.php");
exit();

 } else {
?>
<!DOCTYPE html>
<html lang="en">
<head>
                   <style>
        body {
            margin: 0;
            padding: 0;
            background: linear-gradient(135deg, #0f0c29, #302b63, #24243e);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #fff;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .login-container {
            background: rgba(15, 12, 41, 0.85);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 0 25px rgba(0, 255, 255, 0.3);
            width: 90%;
            max-width: 400px;
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #00ffff;
            text-shadow: 0 0 8px #00ffff;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
            color: #ccc;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 12px;
            margin-bottom: 18px;
            border: none;
            border-radius: 8px;
            background: #111;
            color: #fff;
            box-shadow: inset 0 0 5px #00ffff;
        }

        input::placeholder {
            color: #aaa;
        }

        button {
            width: 100%;
            padding: 12px;
            background: linear-gradient(90deg, #00ffff, #0066ff);
            border: none;
            color: #000;
            font-weight: bold;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 0 15px #00ffff;
        }

        button:hover {
            background: linear-gradient(90deg, #00ccff, #0033cc);
            box-shadow: 0 0 20px #00ffff;
        }

        p {
            text-align: center;
            margin-top: 18px;
            color: #ccc;
        }

        a {
            color: #00ffff;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }
    </style>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <div class="container">
    <h2>Login</h2>
    <form action="proseslogin.php" method="POST">
        Username: <input type="text" name="username" required><br><br>
        Password: <input type="password" name="password" required><br><br>
        <button type="submit">Login</button>
    </form>
    <p>Belum punya akun? <a href="signin.php">Daftar di sini</a></p>
    </div>

    
</body>
</html>
 <?php
 }
 ?>