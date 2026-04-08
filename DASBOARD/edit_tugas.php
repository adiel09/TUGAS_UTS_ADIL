<?php
include '../service/env.php';
    $id = $_GET['id'];
    
    $sql = "SELECT * FROM tugas WHERE ID='$id'";
    $result = $db->query($sql);
if(isset($_POST['edit'])){
    $nama_tugas = $_POST['nama_tugas'];
    $tanggal_tugas = $_POST['tanggal_tugas'];
    $deskripsi_tugas = $_POST['deskripsi_tugas'];

    $sql = "UPDATE tugas
    SET NAMA_TUGAS='$nama_tugas', DATE='$tanggal_tugas', DESKRIPSI='$deskripsi_tugas'
    WHERE ID='$id'";
    if($db->query($sql) === TRUE){
        header("location:dasboard.php");
    }else{
        echo "Error updating record: " . $db->error;
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="POST" action="edit_tugas.php?id=<?= $id ?>">
        <I>masukan data baru</i>
        <input type="text" name="nama_tugas" placeholder="Nama Tugas" required>
        <input type="date" name="tanggal_tugas">
        <input type="text" name="deskripsi_tugas" placeholder="Deskripsi Tugas">
        <button type="submit" name="edit">edit</button>
    </form>
</body>
</html>