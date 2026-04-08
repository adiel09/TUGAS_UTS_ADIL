<?php
include '../service/env.php';
    $id = $_GET['id'];
    
    $sql = "SELECT * FROM tugas WHERE ID='$id'";
    $result = $db->query($sql);
if(isset($_POST['editt'])){
    $nama_kegiatan = $_POST['nama_kegiatan'];
    $tanggal_kegiatan = $_POST['tanggal_kegiatan'];
    $deskripsi_kegiatan = $_POST['deskripsi_kegiatan'];

    $sql = "UPDATE kegiatan
    SET NAMA_KEGIATAN='$nama_kegiatan', DATE='$tanggal_kegiatan', DESKRIPSI='$deskripsi_kegiatan'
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
    <form method="POST" action="edit.kegiatan.php?id=<?= $id ?>">
        <I>masukan data baru</i>
        <input type="text" name="nama_kegiatan" placeholder="Nama Kegiatan" required>
        <input type="date" name="tanggal_kegiatan">
        <input type="text" name="deskripsi_kegiatan" placeholder="Deskripsi Kegiatan">
        <button type="submit" name="editt">edit</button>
    </form>
</body>
</html>