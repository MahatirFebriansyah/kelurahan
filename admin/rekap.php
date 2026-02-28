<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
if(!isset($_SESSION['admin_logged'])){
    header("Location: login.php");
    exit;
}

include "../koneksi.php";

// =====================================================================
// FILTER TANGGAL
// =====================================================================
$where = "";

if (isset($_GET['filter'])) {
    $tgl_mulai  = $_GET['tgl_mulai'];
    $tgl_akhir  = $_GET['tgl_akhir'];

    if (!empty($tgl_mulai) && !empty($tgl_akhir)) {
        $where = "WHERE DATE(disposisi.tanggal_disposisi) BETWEEN '$tgl_mulai' AND '$tgl_akhir'";
    }
}

// =====================================================================
// QUERY DATA
// =====================================================================
$sql = mysqli_query($conn,"
    SELECT 
        disposisi.nomor_surat,
        surat_masuk.dari AS dari_admin,
        disposisi.catatan,
        disposisi.tanggal_disposisi
    FROM disposisi
    JOIN surat_masuk ON disposisi.id_surat = surat_masuk.id
    $where
    ORDER BY disposisi.id DESC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Rekap Disposisi</title>

<style>
body { margin: 0; font-family: Arial; background: #f0f0f0; }
.sidebar { width: 220px; height: 100vh; background: #1a57d8; color: white;
    position: fixed; top: 0; left: 0; padding-top: 20px; }
.sidebar h3 { text-align: center; margin-bottom: 30px; }
.sidebar a { display: block; padding: 12px 20px; color: white; text-decoration: none; font-size: 15px; }
.sidebar a:hover { background: #003fad; }

.content { 
    margin-left: 240px; 
    padding: 20px; 
    overflow-x: hidden; /* HILANGKAN SCROLL HORIZONTAL */
}

/* FILTER BOX */
.filter-box { 
    background:white; 
    padding:15px; 
    border-radius:8px; 
    width:90%; 
    margin-bottom:20px; 
}

input { 
    padding:8px; 
    width:180px; 
    margin-right:10px; 
}

.btn { 
    background:#1a57d8; 
    padding:8px 15px; 
    color:white; 
    border-radius:5px; 
    text-decoration:none; 
    border:none; 
    cursor:pointer; 
}
.btn:hover { background:#003fad; }

/* WRAPPER BIAR TIDAK ADA SCROLL KANAN-KIRI */
.table-wrapper {
    width: 100%;
    overflow-x: auto; 
}

/* TABEL */
table { 
    width: 100%; 
    border-collapse: collapse; 
    background: white; 
    margin-top: 15px; 
}

th, td { 
    padding: 10px; 
    border: 1px solid #ccc; 
}
th { 
    background: #1a57d8; 
    color: white; 
}

@media print {
    .sidebar, .filter-box, .btn { display: none; }
    .content { margin-left:0; }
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
    <h2>Rekap Disposisi</h2>

    <!-- FILTER -->
    <div class="filter-box">
        <form method="GET">
            <label><b>Tanggal Mulai:</b></label>
            <input type="date" name="tgl_mulai" value="<?= $_GET['tgl_mulai'] ?? '' ?>">

            <label><b>Tanggal Akhir:</b></label>
            <input type="date" name="tgl_akhir" value="<?= $_GET['tgl_akhir'] ?? '' ?>">

            <button type="submit" name="filter" class="btn">Filter</button>

            <a href="rekap.php" class="btn" style="padding:8px 15px;">Reset</a>

            <button type="button" onclick="window.print()" class="btn" style="background:green;">
                Print
            </button>
        </form>
    </div>

    <!-- TABLE -->
    <div class="table-wrapper">
        <table>
            <tr>
                <th>No</th>
                <th>Nomor Surat</th>
                <th>Dari</th>
                <th>Catatan</th>
                <th>Tanggal Disposisi</th>
            </tr>

            <?php 
            $no = 1;
            while($d = mysqli_fetch_assoc($sql)){ ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $d['nomor_surat'] ?></td>
                    <td><?= $d['dari_admin'] ?></td>
                    <td><?= nl2br($d['catatan']) ?></td>
                    <td><?= $d['tanggal_disposisi'] ?></td>
                </tr>
            <?php } ?>

        </table>
    </div>
</div>

</body>
</html>
