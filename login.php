<?php
require "koneksi.php";
session_start();

$msg = '';

if (isset($_POST['submit'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $select_user = mysqli_query($conn, "SELECT * FROM user WHERE email = '$email' AND password = '$password'");

    if (mysqli_num_rows($select_user) > 0) {
        $row = mysqli_fetch_assoc($select_user);

        // Simpan data session
        $_SESSION['user_id'] = $row['id_user'];
        $_SESSION['username'] = $row['username'];
        $_SESSION['role'] = $row['role'];

        // Arahkan otomatis sesuai role
        if ($row['role'] == 'admin') {
            header('location: project/admin_page.php');
        } else {
            header('location: borneoplatters.php');
        }
        exit();
    } else {
        $msg = "Email atau password salah!";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body>
    <div class="form">
        <form action="" method="post">
            <h2>Login</h2>
            <p class="msg"><?= $msg ?></p>

            <div class="form-group">
                <input type="email" name="email" placeholder="Enter Your Email" class="form-control" required>
            </div>
            <div class="form-group">
                <input type="password" name="password" placeholder="Enter Your Password" class="form-control" required>
            </div>
            <button class="btn font-weight-bold" name="submit">Login Now</button>
            <p>Don't have an Account? <a href="register.php">Register Now</a></p>
        </form>
    </div>
</body>
</html>
