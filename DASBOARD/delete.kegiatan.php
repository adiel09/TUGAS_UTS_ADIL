<?php
include '../service/env.php';
$id = $_GET['id'];
$sql = "DELETE FROM kegiatan WHERE ID='$id'";
if($db->query($sql) === TRUE){
    header("location:dasboard.php");
}else{
    echo "Error deleting record: " . $db->error;
}
?>