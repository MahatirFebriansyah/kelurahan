<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
if(!isset($_SESSION['admin_logged'])){
    header("Location: login.php");
    exit;
}

include "../koneksi.php";

// Ambil ID
$id = $_GET['id'] ?? 0;

// Ambil data disposisi keluar
$data = mysqli_query($conn, "SELECT * FROM disposisi_keluar WHERE id='$id'");
$d = mysqli_fetch_assoc($data);

if (!$d) {
    echo "Data tidak ditemukan!";
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Detail Disposisi Keluar</title>

<style>
body { margin:0; font-family:Arial; background:#f0f0f0; }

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

/* CONTENT */
.content {
    margin-left:240px;
    padding:20px;
}

/* BOX */
.box {
    background:white;
    width:70%;
    padding:25px;
    border-radius:10px;
    box-shadow:0 3px 10px rgba(0,0,0,0.15);
}

table {
    width:100%;
    border-collapse:collapse;
}

td {
    padding:10px;
    border-bottom:1px solid #ccc;
}

.label {
    font-weight:bold;
    width:200px;
}

.btn {
    background:#1a57d8;
    padding:10px 15px;
    color:white;
    border-radius:6px;
    text-decoration:none;
}
.btn:hover { background:#003fad; }

.btn-green {
    background:green;
}
.btn-green:hover {
    background:#0e7a0e;
}

@media print {
    .sidebar, .btn { display:none; }
    .content { margin-left:0; }
    .box { width:100%; box-shadow:none; }
}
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

<h2>Detail Disposisi Keluar</h2>

<div class="box">
    <table>
        <tr>
            <td class="label">Tanggal Keluar</td>
            <td><?= $d['tanggal_keluar'] ?></td>
        </tr>
        <tr>
            <td class="label">Tanggal Surat Dibuat</td>
            <td><?= $d['tanggal_surat'] ?></td>
        </tr>
        <tr>
            <td class="label">Dari</td>
            <td><?= $d['dari'] ?></td>
        </tr>
        <tr>
            <td class="label">Nomor Surat</td>
            <td><?= $d['nomor_surat'] ?></td>
        </tr>
        <tr>
            <td class="label">Kepada</td>
            <td><?= $d['kepada'] ?></td>
        </tr>
        <tr>
            <td class="label">Catatan</td>
            <td><?= nl2br($d['catatan']) ?></td>
        </tr>
    </table>

    <br><br>

    <a class="btn" href="rekap_keluar.php">Kembali</a>
    <button class="btn btn-green" onclick="window.print()">Print</button>

</div>

</div>

</body>
</html>
