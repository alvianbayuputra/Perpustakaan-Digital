<?php
session_start();
include "inc/koneksi.php";

// Jika sudah login, langsung lempar ke dashboard
if (isset($_SESSION['username'])) {
    header("location:dashboard.php");
    exit;
}

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = "SELECT * FROM users 
              WHERE username='$username' AND password='$password'";
    $hasil = mysqli_query($koneksi, $query);
    $cek = mysqli_num_rows($hasil);

    if ($cek > 0) {
        $_SESSION['username'] = $username;
        // PERBAIKAN DI SINI: dashbord.php -> dashboard.php
        header("location:dashboard.php");
        exit;
    } else {
        $error = "Maaf, login gagal! Username atau Password salah.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login Perpustakaan</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #cecece, #f5e6d3);
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container {
            background: #fffaf4;
            width: 360px;
            padding: 30px;
            border-radius: 18px;
            box-shadow: 0 20px 40px rgba(90, 60, 30, 0.25);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #000000;
            font-weight: 600;
        }

        label {
            font-size: 14px;
            color: #000000;
            font-weight: 500;
        }

        input {
            width: 100%;
            padding: 10px 14px;
            margin-top: 6px;
            margin-bottom: 12px;
            border-radius: 8px;
            border: 1px solid #c8a98a;
            outline: none;
        }

        input:focus {
            border-color: #6f4e37;
            box-shadow: 0 0 0 2px rgba(111, 78, 55, 0.2);
        }

        button {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #6f4e37, #a47148);
            color: #fff;
            border: none;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(111, 78, 55, 0.4);
        }

        .error {
            color: red;
            text-align: center;
            margin-bottom: 10px;
            font-size: 14px;
            background-color: #ffe6e6;
            padding: 8px;
            border-radius: 5px;
        }
    </style>
</head>

<body>
    <div class="container">
        <h2>LOGIN ADMIN</h2>

        <?php if (isset($error)) { ?>
            <div class="error"><?= $error; ?></div>
        <?php } ?>

        <form method="POST">
            <label>Username</label>
            <input type="text" name="username" required placeholder="Masukkan username">

            <label>Password</label>
            <input type="password" name="password" required placeholder="Masukkan password">

            <button type="submit" name="login">Login Masuk</button>
        </form>
    </div>
</body>
</html>