<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$host = "172.20.10.3"; 
$user = "disposisi_user";
$pass = "12345";
$db   = "disposisi_db";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
