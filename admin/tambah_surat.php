<?php
session_start();
if(!isset($_SESSION['admin_logged'])){
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Upload Surat Masuk</title>

<style>
body {
    margin: 0;
    font-family: Arial;
    background: #f0f0f0;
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

.sidebar h3 {
    text-align: center;
    margin-bottom: 30px;
}

.sidebar a {
    display: block;
    padding: 12px 20px;
    color: white;
    text-decoration: none;
    font-size: 15px;
}

.sidebar a:hover {
    background: #003fad;
}

/* CONTENT */
.content {
    margin-left: 240px;
    padding: 20px;
    display: flex;
    flex-direction: column;
    align-items: center;
}

/* FORM BOX (LEBIH BESAR) */
.form-box {
    background: white;
    padding: 35px;
    width: 550px; 
    border-radius: 12px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.20);
}

input, button {
    width: 100%;
    padding: 12px;
    margin-top: 12px;
}

button {
    background:#1a57d8;
    color:white;
    border:none;
    border-radius:5px;
    cursor:pointer;
    font-size: 16px;
}

button:hover {
    background:#0d46a0;
}
</style>

</head>
<body>

<!-- SIDEBAR -->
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

<!-- CONTENT -->
<div class="content">

    <h2 style="text-align:center; width:100%;">Upload Surat Masuk</h2>

    <div class="form-box">
        <form action="proses_tambah.php" method="POST" enctype="multipart/form-data">

            <label>Dari (Asal Surat):</label>
            <input type="text" name="dari" required>

            <label>Tanggal Surat Dibuat:</label>
            <input type="date" name="tanggal_surat" required>

            <label>Tanggal Surat</label>
            <input type="date" name="tanggal_upload" required>

            <label>File Surat :</label>
            <input type="file" name="file_surat" required>

            <button type="submit">Upload</button>
        </form>

    </div>

</div>

</body>
</html>
