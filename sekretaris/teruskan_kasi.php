<?php
session_start();
include "../koneksi.php";

$id = $_GET['id'];

mysqli_query($conn, "
    UPDATE disposisi 
    SET status = 'diteruskan_kasi'
    WHERE id = '$id'
");

echo "<script>
        alert('Surat berhasil diteruskan ke Kasi!');
        window.location='dashboard.php';
      </script>";
exit;
?>
