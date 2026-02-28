<?php
session_start();
if(!isset($_SESSION['lurah_logged'])){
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
<title>Dashboard Lurah</title>

<!-- Auto Refresh tiap 5 detik -->
<meta http-equiv="refresh" content="5">

<style>
body {
    margin: 0; font-family: Arial; background: #f0f0f0;
}
.sidebar {
    width: 220px; height: 100vh; background: #1a57d8; color: white;
    position: fixed; top: 0; left: 0; padding-top: 20px;
}
.sidebar h3 { text-align: center; margin-bottom: 30px; }
.sidebar a {
    display: block; padding: 12px 20px; color: white;
    text-decoration: none; font-size: 15px;
}
.sidebar a:hover { background: #003fad; }

.content { margin-left: 240px; padding: 20px; }

table { width: 100%; border-collapse: collapse; background: white; }
th, td { padding: 10px; border: 1px solid #ccc; }

th { background: #1a57d8; color: white; }

.btn {
    background:#1a57d8; padding:6px 10px;
    color:white; text-decoration:none; border-radius:5px;
}

.status-done {
    color: green;
    font-weight: bold;
}
.title { color:#1a57d8; font-size:24px; font-weight:bold; }
</style>

</head>
<body>

<div class="sidebar">
    <h3>Lurah</h3>
    <a href="../index.php">🏠 Home</a>
    <a href="dashboard.php">📄 Dashboard</a>
    <a href="../logout.php">🚪 Logout</a>
</div>

<div class="content">
    <div class="title">Daftar Surat Masuk</div>

    <table>
        <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Dari</th>
            <th>File</th>
            <th>Aksi</th>
        </tr>

        <?php 
        $no = 1;
        while($row = mysqli_fetch_assoc($surat)){ ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $row['tanggal_upload'] ?></td>
                <td><?= $row['dari'] ?></td>
                <td>
                    <a class="btn" href="../uploads/<?= $row['file_surat'] ?>" target="_blank">Lihat</a>
                </td>
                <td>
                    <?php if ($row['status'] == 'baru') { ?>
                        <a class="btn" href="disposisi.php?id=<?= $row['id'] ?>">Disposisikan</a>
                    <?php } else { ?>
                        <span class="status-done">✔ Sudah Didisposisi</span>
                    <?php } ?>
                </td>
            </tr>
        <?php } ?>

    </table>
</div>

</body>
</html>
