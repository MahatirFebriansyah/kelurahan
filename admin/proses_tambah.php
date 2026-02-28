<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
if (!isset($_SESSION['admin_logged'])) {
    header("Location: login.php");
    exit;
}

include "../koneksi.php";

$dari = $_POST['dari'];
$tanggal_surat = $_POST['tanggal_surat']; // tanggal surat
$tanggal_upload = $_POST['tanggal_upload']; // tanggal masuk / upload

$file = $_FILES['file_surat']['name'];
$tmp = $_FILES['file_surat']['tmp_name'];

$folder = "../uploads/";

// Rename file agar unik
$new_name = time() . "_" . $file;

// Upload file
move_uploaded_file($tmp, $folder . $new_name);

// Simpan data ke database
$query = "INSERT INTO surat_masuk (dari, tanggal_surat, tanggal_upload, file_surat, status)
          VALUES ('$dari', '$tanggal_surat', '$tanggal_upload', '$new_name', 'baru')";

mysqli_query($conn, $query);

// Kembali ke dashboard
header("Location: dashboard.php");
exit;
?>
