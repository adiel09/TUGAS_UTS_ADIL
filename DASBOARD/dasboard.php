<?php
include '../service/env.php';
function daftar_kegiatan(){
   include '../service/env.php';
    $sql_kegiatan = "SELECT * FROM kegiatan";
    $result_kegiatan = $db->query($sql_kegiatan);
    

    while($row_kegiatan = $result_kegiatan->fetch_assoc()){
        echo "<tr class='item'>";
        echo "<td>" . $row_kegiatan['NAMA_KEGIATAN'] . "</td>";
        echo "<td>" . $row_kegiatan['DATE'] . "</td>";
        echo "<td>" . $row_kegiatan['DESKRIPSI'] . "</td>";
        echo "<td><a href='edit.kegiatan.php?id=" . $row_kegiatan['ID'] . "'>Edit</a></td>";
        echo "<td><a href='delete.kegiatan.php?id=" . $row_kegiatan['ID'] . "'name='delete'>Delete</a></td>";
        echo "</tr>";
    }
    
}

function daftar_tugas(){
    include '../service/env.php';
    $sql_tugas = "SELECT * FROM tugas";
    $result_tugas = $db->query($sql_tugas);

    while($row_tugas = $result_tugas->fetch_assoc()){
        echo "<tr class='item'>";
        echo "<td>" . $row_tugas['NAMA_TUGAS'] . "</td>";
        echo "<td>" . $row_tugas['DATE'] . "</td>";
        echo "<td>" . $row_tugas['DESKRIPSI'] . "</td>";
        echo "<td><a href='edit_tugas.php?id=" . $row_tugas['ID'] . "'>Edit</a></td>";
        echo "<td><a href='delete.tugas.php?id=" . $row_tugas['ID'] . "' name='delete'>Delete</a></td>";
        echo "</tr>";
    }

    }
    

$message_kegiatan = '';
$message_tugas = '';
if(isset($_POST['tambah-kegiatan'])){
    $nama_kegiatan = $_POST['nama_kegiatan'];
    $tanggal_kegiatan = $_POST['tanggal_kegiatan'];
    $deskripsi_kegiatan = $_POST['deskripsi_kegiatan'];

    $sql = "INSERT INTO kegiatan (NAMA_KEGIATAN, DATE, DESKRIPSI) VALUES ('$nama_kegiatan', '$tanggal_kegiatan', '$deskripsi_kegiatan')";
    if($db->query($sql)){
        $message_kegiatan = 'Kegiatan berhasil ditambahkan';
    } else {
        $message_kegiatan = 'Gagal menambahkan kegiatan: ' . $db->error;
    }
}

if(isset($_POST['tambah-tugas'])){
    $nama_tugas = $_POST['nama_tugas'];
    $tanggal_tugas = $_POST['tanggal_tugas'];
    $deskripsi_tugas = $_POST['deskripsi_tugas'];

    $sql = "INSERT INTO tugas (NAMA_TUGAS, DATE, DESKRIPSI) VALUES ('$nama_tugas', '$tanggal_tugas', '$deskripsi_tugas')";
    if($db->query($sql)){
        $message_tugas = 'Tugas berhasil ditambahkan';
        header("Location: dasboard.php");
        exit();
    } else {
        $message_tugas = 'Gagal menambahkan tugas: ' . $db->error;
    }
}
if(isset($_GET['delete_kegiatan'])) {
    $id = $_GET['delete_kegiatan'];
    $sql = "DELETE FROM kegiatan WHERE ID='$id'";
    if($db->query($sql) === TRUE){
        header("location:dasboard.php");
    }else{
        echo "Error deleting record: " . $db->error;
    }
}
if(isset($_GET['delete_tugas'])) {
    $id = $_GET['delete_tugas'];
    $sql = "DELETE FROM tugas WHERE ID='$id'";
    if($db->query($sql) === TRUE){
        header("location:dasboard.php");
    }else{
        echo "Error deleting record: " . $db->error;
    }
}

$db = new PDO("mysql:host=localhost;dbname=adil", "root", "");

$data = tampil_anggota();
function koneksi() {
    try {
        $db = new PDO("mysql:host=localhost;dbname=adil", "root", "");
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $db;
    } catch (PDOException $e) {
        die("Koneksi gagal: " . $e->getMessage());
    }
}
function tambah_anggota($nama, $jabatan) {
    $db = koneksi();
    $sql = "INSERT INTO anggota (nama, jabatan) VALUES (:nama, :jabatan)";
    $stmt = $db->prepare($sql);
    return $stmt->execute([
        ':nama' => $nama,
        ':jabatan' => $jabatan
    ]);
}

if(isset($_POST['simpan'])){
    $nama = $_POST['nama'];
    $jabatan = $_POST['jabatan'];

    if(tambah_anggota($nama, $jabatan)){
        echo "<script>alert('Anggota berhasil ditambahkan');</script>";
    } else {
        echo "<script>alert('Gagal menambahkan anggota');</script>";
    }
}

function tampil_anggota() {
    $db = koneksi();
    $stmt = $db->query("SELECT * FROM anggota");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="das.css">
</head>
<body>

<div class="header">
    Manajemen Kegiatan Organisasi
</div>

<div class="container">
    
    <div class="sidebar">
        <ul>
            <li><a href="#daftar">daftar kegiatan dan tugas</a></li>
            <li><a href="#tambah-kegiatan">tambah kegiatan</a></li>
            <li><a href="#tambah-tugas">tambah tugas</a></li>
            <li><a href="delete.php">kembali</a></li>
            <li><a href="#tambah-anggota">tambah anggota</a></li>
            <li><a href="#tambah-anggota1">tambah anggota1</a></li>
        </ul>
    </div>

    <div class="content" id="daftar">
        <div class="kegiatan">
            <h3>daftar kegiatan dan tugas</h3>
            <div class="bungkus">
                <div class="kegiatan-list">
                    <table>
                        <thead>
                            <tr>
                                <th>Nama Kegiatan</th>
                                <th>Tanggal</th>
                                <th>Deskripsi</th>
                                <th>edit</th>
                                <th>delete</th>
                            </tr>
                        </thead>
                        <tbody class="kegitan">
                            <tr>
                                <?php daftar_kegiatan(); ?>
                            </tr>
                        </tbody>
                    </table>
                </div>

                
                <div class="tugas-list">
                    <table>
                        <thead>
                            <tr>
                                <th>Nama Tugas</th>
                                <th>Tanggal</th>
                                <th>Deskripsi</th>
                                <th>edit</th>
                                <th>delete</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                 <?php daftar_tugas(); ?>
                            </tr
                            
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
        <div class="tambah-kegiatan" id="tambah-kegiatan">
            <h3>tambah kegiatan</h3>
            <form action="dasboard.php" method="post">
                <input type="text" name="nama_kegiatan" placeholder="Nama Kegiatan" required>
                <input type="date" name="tanggal_kegiatan">
                <input type="text" name="deskripsi_kegiatan" placeholder="Deskripsi Kegiatan">
                <button type="submit" name="tambah-kegiatan">Tambah Kegiatan</button>
            </form>
        </div>
        <div class="tambah-tugas" id="tambah-tugas">
            <h3>tambah tugas</h3>
            <form action="dasboard.php" method="post">
                <input type="text" name="nama_tugas" placeholder="Nama Tugas" required>
                <input type="date" name="tanggal_tugas">
                <input type="text" name="deskripsi_tugas" placeholder="Deskripsi Tugas">
                <button type="submit" name="tambah-tugas">Tambah Tugas</button>
            </form>
        </div>
    </div>

</div>
<div class="anggota" id="tambah-anggota">
    <h2>Tambah Anggota</h2>

<form method="POST">
    <label>Nama:</label><br>
    <input type="text" name="nama" required><br><br>

    <label>Jabatan:</label><br>
    <input type="text" name="jabatan" required><br><br>

    <button type="submit" name="simpan">Simpan</button>
</form>
    
</div>
<div class="anggota1" id="tambah-anggota1">
    <h2>Tambah Anggota</h2>

<form method="POST">
    Nama:<br>
    <input type="text" name="nama" required><br><br>

    Jabatan:<br>
    <select name="jabatan">
        <option value="Ketua">Ketua</option>
        <option value="Sekretaris">Sekretaris</option>
        <option value="Bendahara">Bendahara</option>
    </select><br><br>

    <button type="submit" name="simpan">Simpan</button>
</form>

<hr>

<h2>Daftar Anggota</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Jabatan</th>
    </tr>

    <?php $no = 1; ?>
    <?php foreach($data as $row): ?>
    <tr>
        <td><?= $no++ ?></td>
        <td><?= $row['nama'] ?></td>
        <td><?= $row['jabatan'] ?></td>
    </tr>
    <?php endforeach; ?>
</table>
</div>

</body>
</html>