<?php
$host = "127.0.0.1";
$user = "root";
$pass = "";
$db = "universitas_bayoh";
$koneksi = mysqli_connect($host, $user, $pass, $db);

// Cek koneksi
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>