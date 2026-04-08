<?php
include '../service/env.php';
$id = $_GET['id'];
$sql = "DELETE FROM tugas WHERE ID='$id'";
if($db->query($sql)){
    header("location:dasboard.php");
}else{
    echo "Error deleting record: " . $db->error;    
}
?>