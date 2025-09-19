<?php
$host = "localhost";
$user = "xiirpl3-29";
$pass = "0072707062";
$db   = "db_xiirpl3-29_1";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
