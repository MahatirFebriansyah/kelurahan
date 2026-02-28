<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
if(!isset($_SESSION['sekre_logged'])){
    header("Location: login.php");
    exit;
}

include "../koneksi.php";

// Ambil semua disposisi yang perlu ditampilkan
$disposisi = mysqli_query($conn, "
    SELECT d.*, s.dari, s.tanggal_upload, s.tanggal_surat, s.file_surat
    FROM disposisi d
    JOIN surat_masuk s ON d.id_surat = s.id
    WHERE d.status IN ('dari_lurah', 'selesai_sekre', 'menunggu_kasi')
    ORDER BY d.id DESC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard Sekretaris</title>

<meta http-equiv="refresh" content="5">

<style>
body { margin: 0; font-family: Arial; background: #f0f0f0; }
.sidebar { width: 220px; height: 100vh; background: #1a57d8; color:white;
    position: fixed; top:0; left:0; padding-top:20px; }
.sidebar h3 { text-align:center; margin-bottom:25px; }
.sidebar a { display:block; padding:12px 20px; color:white; text-decoration:none; }
.sidebar a:hover { background:#003fad; }

.content { margin-left:240px; padding:20px; }
table { width:100%; border-collapse:collapse; background:white; margin-top:20px;}
th, td { padding:10px; border:1px solid #ccc; }
th { background:#1a57d8; color:white; }
.title { font-size:22px; margin-top:20px; font-weight:bold; color:#1a57d8; }

.btn { background:#1a57d8; padding:6px 10px; color:white; border-radius:5px; text-decoration:none; }
.btn:hover { background:#003fad; }
.btn-green { background:green; }
.btn-red   { background:#d81717; }
.badge { padding:5px 10px; border-radius:5px; color:white; }
.badge-selesai { background:green; }
.badge-menunggu { background:orange; }
</style>

</head>
<body>

<div class="sidebar">
    <h3>Sekretaris</h3>
    <a href="../index.php">🏠 Home</a>
    <a href="dashboard.php">📄 Dashboard</a>
    <a href="../logout.php">🚪 Logout</a>
</div>

<div class="content">

    <div class="title">Disposisi dari Lurah</div>

    <table>
        <tr>
            <th>No</th>
            <th>Dari</th>
            <th>Tanggal Surat Dibuat</th>
            <th>Tanggal Surat Masuk</th>
            <th>Tujuan</th>
            <th>Catatan</th>
            <th>Surat</th>
            <th>Aksi</th>
            <th>Status</th>
        </tr>

        <?php 
        $no=1;
        while($d = mysqli_fetch_assoc($disposisi)){ ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $d['dari'] ?></td>
            <td><?= $d['tanggal_surat'] ?></td>
            <td><?= $d['tanggal_upload'] ?></td>
            <td><?= strtoupper($d['kepada']) ?></td>
            <td><?= nl2br($d['catatan']) ?></td>

            <td>
                <a class="btn" href="../uploads/<?= $d['file_surat'] ?>" target="_blank">Lihat</a>
            </td>

            <td>
                <?php if($d['status'] == "dari_lurah"): ?>
                    
                    <?php if($d['kepada'] == "sekretaris"): ?>
                        <a class="btn" href="proses_terima.php?id=<?= $d['id'] ?>">Terima</a>
                    <?php else: ?>
                        <a class="btn" href="teruskan_kasi.php?id=<?= $d['id'] ?>">Teruskan ke Kasi</a>
                    <?php endif; ?>

                <?php else: ?>
                    <span style="color:gray;">Tidak ada aksi</span>
                <?php endif; ?>
            </td>

            <td>
                <?php if($d['status'] == 'selesai_sekre'): ?>
                    <span class="badge badge-selesai">Selesai</span>

                <?php elseif($d['status'] == 'menunggu_kasi'): ?>
                    <span class="badge badge-menunggu">Menunggu Kasi</span>

                <?php else: ?>
                    <span class="badge" style="background:blue;">Baru</span>
                <?php endif; ?>
            </td>

        </tr>
        <?php } ?>
    </table>

</div>
</body>
</html>
