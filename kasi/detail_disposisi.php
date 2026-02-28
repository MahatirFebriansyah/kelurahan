<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
if(!isset($_SESSION['kasi_logged'])){
    header("Location: login.php");
    exit;
}

include "../koneksi.php";

$id = $_GET['id'] ?? 0;

// Ambil data disposisi + surat masuk
$q = mysqli_query($conn, "
    SELECT disposisi.*, 
           surat_masuk.file_surat,
           surat_masuk.dari AS dari_admin,
           surat_masuk.tanggal_surat,
           surat_masuk.tanggal_upload
    FROM disposisi
    JOIN surat_masuk ON disposisi.id_surat = surat_masuk.id
    WHERE disposisi.id = '$id'
");

$data = mysqli_fetch_assoc($q);

if(!$data){
    echo "Data tidak ditemukan!";
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Detail Disposisi</title>

<style>
body { margin:0; font-family:Arial; background:#f0f0f0; }

/* SIDEBAR */
.sidebar {
    width:220px;
    height:100vh;
    background:#1a57d8;
    color:white;
    position:fixed;
    top:0;
    left:0;
    padding-top:20px;
}
.sidebar h3 {
    text-align:center;
    margin-bottom:30px;
}
.sidebar a {
    display:block;
    padding:12px 20px;
    color:white;
    text-decoration:none;
    font-size:15px;
}
.sidebar a:hover {
    background:#003fad;
}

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
    vertical-align:top;
}

.label {
    font-weight:bold;
    width:220px;
}

/* BUTTON */
.btn {
    background:#1a57d8;
    padding:10px 15px;
    color:white;
    border-radius:6px;
    text-decoration:none;
    border:none;
    cursor:pointer;
}
.btn:hover { background:#003fad; }

.btn-green {
    background:green;
}
.btn-green:hover {
    background:#0e7a0e;
}

/* PRINT */
@media print {
    .sidebar, .btn { display:none; }
    .content { margin-left:0; }
    .box { width:100%; box-shadow:none; }
}
</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h3>Kasi</h3>
    <a href="../index.php">🏠 Home</a>
    <a href="dashboard.php">📄 Dashboard</a>
    <a href="disposisi_masuk.php">📥 Disposisi Masuk</a>
    <a href="../logout.php">🚪 Logout</a>
</div>

<!-- CONTENT -->
<div class="content">

<h2>Detail Disposisi</h2>

<div class="box">
    <table>

        <tr>
            <td class="label">Nomor Surat</td>
            <td><?= $data['nomor_surat'] ?></td>
        </tr>

        <tr>
            <td class="label">Tanggal Surat Dibuat</td>
            <td><?= $data['tanggal_surat'] ?></td>
        </tr>

        <tr>
            <td class="label">Tanggal Surat Masuk</td>
            <td><?= $data['tanggal_upload'] ?></td>
        </tr>

        <tr>
            <td class="label">Dari</td>
            <td><?= $data['dari_admin'] ?></td>
        </tr>

        <tr>
            <td class="label">Kepada</td>
            <td><?= $data['kepada'] ?></td>
        </tr>

        <tr>
            <td class="label">Tanggal Disposisi</td>
            <td><?= $data['tanggal_disposisi'] ?></td>
        </tr>

        <tr>
            <td class="label">Catatan</td>
            <td><?= nl2br($data['catatan']) ?></td>
        </tr>

        <tr>
            <td class="label">File Surat</td>
            <td>
                <a class="btn" href="../uploads/<?= $data['file_surat'] ?>" target="_blank">
                    Lihat Surat
                </a>
            </td>
        </tr>

    </table>

    <br><br>

    <a class="btn" href="dashboard.php">Kembali</a>
    <button class="btn btn-green" onclick="window.print()">Print</button>

</div>

</div>

</body>
</html>
