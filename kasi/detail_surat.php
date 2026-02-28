<?php
session_start();
if(!isset($_SESSION['kasi_logged'])){
    header("Location: login.php");
    exit;
}

include "../koneksi.php";

$id = $_GET['id'];

$q = mysqli_query($conn, "
    SELECT disposisi.*, surat_masuk.file_surat 
    FROM disposisi
    JOIN surat_masuk ON disposisi.id_surat = surat_masuk.id
    WHERE disposisi.id='$id'
");

$data = mysqli_fetch_assoc($q);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<title>Detail Surat</title>
<style>
body{ font-family:Arial; background:#f2f2f2; padding:20px; }
.box{
    width:600px; margin:auto; background:white; padding:20px;
    border-radius:8px; box-shadow:0 0 10px #ccc;
}
.btn{ padding:8px 12px; background:#1a57d8; color:white; text-decoration:none; border-radius:5px; }
</style>
</head>
<body>

<div class="box">
    <h2>Detail Surat & Disposisi</h2>

    <p><b>Surat:</b></p>
    <a class="btn" href="../uploads/<?= $data['file_surat'] ?>" target="_blank">Lihat Surat</a>

    <p><b>Catatan Disposisi:</b><br>
    <?= nl2br($data['catatan']) ?>
    </p>

    <p><b>Diteruskan Ke:</b> <?= $data['diteruskan_ke'] ?></p>
    <p><b>Status:</b> <?= $data['status'] ?></p>

    <a class="btn" href="dashboard.php">Kembali</a>
</div>

</body>
</html>
