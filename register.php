<?php
require "koneksi.php";
session_start();

$msg = '';
if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $cpassword = $_POST['cpassword'];

    // Cek apakah email sudah terdaftar
    $select1 = "SELECT * FROM `user` WHERE email = '$email'";
    $select_user = mysqli_query($conn, $select1);

    if (mysqli_num_rows($select_user) > 0) {
        $msg = "User already exists!";
    } elseif ($password != $cpassword) {
        $msg = "Password dan konfirmasi password tidak cocok!";
    } 
    elseif (!preg_match('/^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d]{6,}$/', $password)) {
        $msg = "Password harus mengandung huruf dan angka, minimal 6 karakter!";
    } 
    else {
        $insert1 = "INSERT INTO `user`(`nama`, `email`, `password`,`role`) 
                    VALUES ('$name', '$email', '$password','user')";
        mysqli_query($conn, $insert1);
        header('location:login.php');
        exit();
    }

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
    
</head>
<body>
    <div class="form">
        <form action="" method="post">
            <h2>Registration</h2>
            <p class="msg"><?= $msg ?></p>

            <div class="form-group">
                <input type="text" name="name" placeholder="Enter Your Name" class="form-control" required>
            </div>
            <div class="form-group">
                <input type="email" name="email" placeholder="Enter Your Email" class="form-control" required>
            </div>
            <div class="form-group">
                <input type="password" name="password" placeholder="Enter Your Password" class="form-control" required>
            </div>
            <div class="form-group">
                <input type="password" name="cpassword" placeholder="Confirm Your Password" class="form-control" required>
            </div>

            <button class="btn font-weight-bold" name="submit">Register Now</button>
            <p>Already have an Account? <a href="login.php">Login Now</a></p>
        </form>
    </div>
</body>
</html>
