<?php
$host = "localhost:3307";
$user = "root";
$pass = "";
$db   = "db_inventaris";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>