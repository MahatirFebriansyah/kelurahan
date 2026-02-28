<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
if(!isset($_SESSION['lurah_logged'])){
    header("Location: login.php");
    exit;
}

include "../koneksi.php";

$id_surat     = $_POST['id_surat'];
$nomor_surat  = $_POST['nomor_surat'];
$kepada       = $_POST['kepada'];
$catatan      = $_POST['catatan'];

// STATUS KIRIM KE SEKRETARIS
$status = "dari_lurah";

// INSERT KE TABEL DISPOSISI
$sql = "INSERT INTO disposisi (id_surat, nomor_surat, kepada, catatan, status, tanggal_disposisi)
        VALUES ('$id_surat', '$nomor_surat', '$kepada', '$catatan', '$status', NOW())";

if(mysqli_query($conn, $sql)){

    mysqli_query($conn, "
        UPDATE surat_masuk 
        SET status = 'dari_lurah'
        WHERE id = '$id_surat'
    ");

    echo "<script>
            alert('Disposisi berhasil dikirim ke Sekretaris!');
            window.location='dashboard.php';
          </script>";

} else {
    echo "<script>alert('Gagal menyimpan disposisi!'); window.history.back();</script>";
}
?>
