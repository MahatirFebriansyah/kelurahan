<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
if(!isset($_SESSION['admin_logged'])){
    header("Location: login.php");
    exit;
}

include "../koneksi.php";

if(isset($_POST['simpan'])){
    $dari = $_POST['dari'];
    $nomor_surat = $_POST['nomor_surat'];
    $kepada = $_POST['kepada'];
    $catatan = $_POST['catatan'];

    // tanggal upload otomatis
    $tanggal_keluar = date("Y-m-d H:i:s");

    // tanggal surat dibuat (input manual)
    $tanggal_surat = $_POST['tanggal_surat'];

    // upload file
    $file = $_FILES['file_surat']['name'];
    $tmp  = $_FILES['file_surat']['tmp_name'];
    move_uploaded_file($tmp, "../uploads/".$file);

    mysqli_query($conn, "
        INSERT INTO disposisi_keluar 
            (tanggal_keluar, tanggal_surat, dari, nomor_surat, kepada, catatan, file_surat, dibuat_oleh)
        VALUES 
            ('$tanggal_keluar', '$tanggal_surat', '$dari', '$nomor_surat', '$kepada', '$catatan', '$file', 'admin')
    ");

    header("Location: rekap_keluar.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Disposisi Keluar</title>

<style>
body {
    margin:0;
    font-family: Arial;
    background:#f0f0f0;
}
/* SIDEBAR */
.sidebar {
    width: 220px;
    height: 100vh;
    background: #1a57d8;
    color: white;
    position: fixed;
    top: 0;
    left: 0;
    padding-top: 20px;
}
.sidebar h3 { text-align: center; margin-bottom: 30px; }
.sidebar a { display: block; padding: 12px 20px; color: white; text-decoration: none; font-size: 15px; }
.sidebar a:hover { background: #003fad; }
.content { margin-left:240px; padding:20px; display:flex; justify-content:center; }
.form-box {
    background:white; width:550px; padding:35px;
    border-radius:12px; box-shadow:0 3px 10px rgba(0,0,0,0.2);
}
input, textarea {
    width:100%; padding:12px; margin-top:12px;
    border:1px solid #ccc; border-radius:6px;
}
button {
    width:100%; padding:12px; margin-top:18px;
    background:#1a57d8; color:white; border:none; border-radius:6px;
    cursor:pointer; font-size:16px;
}
button:hover { background:#0d46a0; }
</style>

</head>
<body>

<div class="sidebar">
    <h3>Admin</h3>
    <a href="../index.php">🏠 Home</a>
    <a href="dashboard.php">📄 Dashboard</a>
    <a href="tambah_surat.php">📤 Tambah Surat Masuk</a>
    <a href="disposisi_keluar.php">📤 Disposisi Keluar</a>
    <a href="rekap_keluar.php">📑 Rekap Disposisi Keluar</a>
    <a href="rekap.php">📑 Rekap Disposisi Masuk</a>
    <a href="../logout.php">🚪 Logout</a>
</div>

<div class="content">

<div class="form-box">
    <h2 style="text-align:center;">Form Disposisi Keluar</h2>

    <form method="POST" enctype="multipart/form-data">

        <label>Dari:</label>
        <input type="text" name="dari" required>

        <label>Nomor Surat:</label>
        <input type="text" name="nomor_surat" required>

        <label>Kepada:</label>
        <input type="text" name="kepada" required>

        <label>Tanggal Surat Dibuat:</label>
        <input type="date" name="tanggal_surat" required>

        <label>Catatan:</label>
        <textarea name="catatan" rows="4" required></textarea>

        <label>Upload File Surat:</label>
        <input type="file" name="file_surat" required>

        <button type="submit" name="simpan">Simpan Disposisi</button>
    </form>
</div>

</div>

</body>
</html>
