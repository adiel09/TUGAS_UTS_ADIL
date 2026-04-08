<?php
include '../service/env.php';
$login_message = "";
if(isset($_POST['masuk'])){
    $nama = $_POST['nama'];
    $password = $_POST['password'];

    $query = "SELECT * FROM user WHERE NAMA='$nama' AND PASSWORD='$password'";
    $result = mysqli_query($db, $query);

    if(mysqli_num_rows($result) > 0){
        header("Location: http://localhost/ADIL/DASBOARD/dasboard.php");
exit();
    } else {
        $login_message = "Nama atau password salah!";
    }
}

if(isset($_POST['register'])){
    header("Location: http://localhost/ADIL/LOGIN/daftar.php");

}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="login.css">
</head>
<body>

<div class="login-section">
    <div class="circle"> <h1>SELAMAT DATANG</h1></div>

    <div class="login-box">
    <form action="index.php" method="post">
        <h2>login</h2>
        <?= $login_message ?>
        <input type="text" placeholder="nama" name="nama">
        <input type="password" placeholder="password" name="password">
        <div class="btn-group">
            <button type="submit" name="masuk">masuk</button>
            <button type="submit" name="register">daftar</button>
        </div>
        
    </form>
    </div>
</div>

</body>
</html>