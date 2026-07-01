<?php

$host = "locallhost";
$user = "root";
$pass = "";
$db   = "umkm_shop";

$conn = mysqli_connect($host, $user, $pass, $db, 3307);

if (!conn) {
    die("koneksi gagal: " . mysqli_connect_error();)
}

?>