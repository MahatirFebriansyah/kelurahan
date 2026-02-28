<?php
session_start();
include "../koneksi.php";

$id = $_GET['id'];

// Update status disposisi jadi selesai
mysqli_query($conn, "UPDATE disposisi SET status='selesai_sekre' WHERE id='$id'");

echo "<script>alert('Surat telah diterima dan ditandai selesai!'); window.location='dashboard.php';</script>";
?>
