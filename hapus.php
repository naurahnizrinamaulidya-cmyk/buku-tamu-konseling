<?php
include "koneksi.php";

$id = $_GET['id'];

mysqli_query($koneksi, "DELETE FROM hewan WHERE id='$id'");

header("Location: lihat.php");
exit;
?>