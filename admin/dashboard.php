<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
if(!isset($_SESSION['admin_logged'])){
    header("Location: login.php");
    exit;
}

include "../koneksi.php";
$surat = mysqli_query($conn, "SELECT * FROM surat_masuk ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard Admin</title>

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
}

/* TABLE */
table {
    width: 100%;
    border-collapse: collapse;
    background: white;
}

th, td {
    padding: 10px;
    border: 1px solid #ccc;
}

th {
    background: #1a57d8;
    color: white;
}

/* BUTTON */
.btn {
    background:#1a57d8;
    padding:6px 10px;
    color:white;
    text-decoration:none;
    border-radius:5px;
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
    <h2>Daftar Surat Masuk</h2>

    <a class="btn" href="tambah_surat.php">+ Upload Surat</a>
    <br><br>

    <table>
        <tr>
            <th>No</th>
            <th>Tanggal Upload</th>
            <th>Tanggal Surat Dibuat</th>
            <th>File Surat</th>
        </tr>

        <?php 
        $no = 1;
        while ($row = mysqli_fetch_assoc($surat)) { ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $row['tanggal_upload'] ?></td>
                <td><?= $row['tanggal_surat'] ?></td>
                <td>
                    <a class="btn" href="../uploads/<?= $row['file_surat'] ?>" target="_blank">
                        Lihat
                    </a>
                </td>
            </tr>
        <?php } ?>
    </table>

</div>

</body>
</html>
