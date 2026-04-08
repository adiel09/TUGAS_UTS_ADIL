<?php
include '../service/env.php';
$login_message = "";

if(isset($_POST['buat'])){
    $nama = $_POST['nama'];
    $password = $_POST['password'];

    $query = "INSERT INTO user (NAMA, PASSWORD) VALUES ('$nama', '$password')";
    if(mysqli_query($db, $query)){
        $login_message = "Akun berhasil dibuat!";
    } else {
        $login_message = "Gagal membuat akun!";
    }
   
}
if(isset($_POST['register'])){
    header("Location: http://localhost/ADIL/LOGIN/daftar.php");
    exit();
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="daftar.css">
</head>
<body>

<div class="login-section">
    <div class="circle"> <h1>SELAMAT DATANG</h1></div>

    <div class="login-box">
    <form action="daftar.php" method="post">
        <h2>DAFTAR</h2>
        <?= $login_message ?>
        <input type="text" placeholder="nama" name="nama">
        <input type="password" placeholder="password" name="password">
        <button type="submit" name="buat" class="buat">daftar</button>
        <a href="index.php">kembali ke login</a>
        
        
    </form>
    </div>
</div>

</body>
</html>