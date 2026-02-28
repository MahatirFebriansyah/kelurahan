<?php
session_start();
if(!isset($_SESSION['kasi_logged'])){
    header("Location: login.php");
    exit;
}

include "../koneksi.php";

$id = $_GET['id'];

// Update status menjadi selesai
mysqli_query($conn, "
    UPDATE disposisi 
    SET status='selesai'
    WHERE id='$id'
");

echo "<script>
        alert('Surat berhasil ditandai SELESAI!');
        window.location='dashboard.php';
      </script>";
