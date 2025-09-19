<?php
include "koneksi.php";
$id = $_GET['id'];
mysqli_query($koneksi, "DELETE FROM lembur WHERE id_lembur='$id'");
header("Location: index.php");
?>
