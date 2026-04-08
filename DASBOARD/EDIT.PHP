<?php
include '../service/env.php';
$NAMA_KEGIATAN = $_GET['NAMA_KEGIATAN'];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="EDIT.PHP">
        <I>masukan data baru</i>
        <input type="text" name="nama_kegiatan" placeholder="Nama Kegiatan" required>
        <input type="date" name="tanggal_kegiatan">
        <input type="text" name="deskripsi_kegiatan" placeholder="Deskripsi Kegiatan">
        <button type="submit" name="edit">edit</button>
    </form>
</body>
</html>