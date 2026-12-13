<?php

$host = "localhost";
$user = "root";
$pass = "";
$db   = "petcare";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if(!$koneksi){
    die("Koneksi gagal");
}

?>