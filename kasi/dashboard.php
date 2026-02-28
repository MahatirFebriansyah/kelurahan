<?php
session_start();
if(!isset($_SESSION['kasi_logged'])){
    header("Location: login.php");
    exit;
}

include "../koneksi.php";

// ==============================
// FILTER "KEPADA"
// ==============================
$where = "";

if (isset($_GET['filter'])) {
    $kepada = $_GET['kepada'];

    if ($kepada != "") {
        $where = "AND disposisi.kepada = '$kepada'";
    }
}

// Ambil disposisi + surat
$data = mysqli_query($conn, "
    SELECT disposisi.*, 
           surat_masuk.file_surat,
           surat_masuk.dari AS dari_admin
    FROM disposisi
    JOIN surat_masuk ON disposisi.id_surat = surat_masuk.id
    WHERE disposisi.status IN ('diteruskan_kasi','selesai')
    $where
    ORDER BY disposisi.id DESC
");

?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard Kasi</title>

<meta http-equiv="refresh" content="5">

<style>
body { margin: 0; font-family: Arial; background: #f0f0f0; }

.sidebar { width: 220px; height: 100vh; background: #1a57d8; color: white;
    position: fixed; top: 0; left: 0; padding-top: 20px; }
.sidebar h3 { text-align: center; margin-bottom: 30px; }
.sidebar a { display: block; padding: 12px 20px; color: white; 
    text-decoration: none; font-size: 15px; }
.sidebar a:hover { background: #003fad; }

.content { margin-left: 240px; padding: 20px; }

table { width: 100%; border-collapse: collapse; background: white; }
th, td { padding: 10px; border: 1px solid #ccc; }
th { background: #1a57d8; color: white; }

.btn { background:#1a57d8; padding:6px 10px; color:white; 
    text-decoration:none; border-radius:5px; }
.btn-green { background:green; color:white; padding:6px 10px; 
    border-radius:5px; text-decoration:none; }

.badge { padding: 6px 12px; border-radius: 5px; 
    color: white; font-weight: bold; }
.badge-red { background: red; }
.badge-green { background: green; }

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
select { padding:8px; }
</style>

</head>
<body>

<div class="sidebar">
    <h3>Kepala Seksi</h3>
    <a href="../index.php">🏠 Home</a>
    <a href="dashboard.php">📄 Dashboard</a>
    <a href="../logout.php">🚪 Logout</a>
</div>

<div class="content">

    <h2>Surat Disposisi Untuk Kasi</h2>

    <!-- FILTER -->
    <div class="filter-box">
        <form method="GET">
            <label><b>Filter Berdasarkan Kepada:</b></label>
            <select name="kepada">
                <option value="">-- Semua --</option>

                <option value="kasi_pemerintahan"
                    <?= ($_GET['kepada'] ?? '') == 'kasi_pemerintahan' ? 'selected' : '' ?>>
                    Kasi Pemerintahan
                </option>

                <option value="kasi_KesRa"
                    <?= ($_GET['kepada'] ?? '') == 'kasi_KesRa' ? 'selected' : '' ?>>
                    Kasi KesRa
                </option>

                <option value="kasi_EkBang"
                    <?= ($_GET['kepada'] ?? '') == 'kasi_EkBang' ? 'selected' : '' ?>>
                    Kasi EkBang
                </option>

            </select>

            <button type="submit" name="filter" class="btn">Filter</button>
            <a href="dashboard.php" class="btn">Reset</a>
        </form>
    </div>

    <table>
        <tr>
            <th>No</th>
            <th>Surat</th>
            <th>No. Surat</th>
            <th>Dari</th>
            <th>Kepada</th>
            <th>Catatan</th>
            <th>Status</th>
            <th>Detail</th>
        </tr>

        <?php
        $no = 1;
        while($d = mysqli_fetch_assoc($data)) { ?>
        <tr>
            <td><?= $no++ ?></td>

            <td>
                <a class="btn" href="../uploads/<?= $d['file_surat'] ?>" target="_blank">Lihat Surat</a>
            </td>

            <!-- nomor_surat dari TABEL DISPOSISI -->
            <td><?= $d['nomor_surat'] ?></td>

            <td><?= $d['dari_admin'] ?></td>

            <td>
                <?php
                    if ($d['kepada'] == 'sekretaris') echo "Sekretaris";
                    elseif ($d['kepada'] == 'kasi_pemerintahan') echo "Kasi Pemerintahan";
                    elseif ($d['kepada'] == 'kasi_KesRa') echo "Kasi KesRa";
                    elseif ($d['kepada'] == 'kasi_EkBang') echo "Kasi EkBang";
                    else echo $d['kepada'];
                ?>
            </td>

            <td><?= nl2br($d['catatan']) ?></td>

            <td>
                <?php if ($d['status'] == 'menunggu_kasi' || $d['status'] == 'diteruskan_kasi') { ?>

                    <span class="badge badge-red">BELUM SELESAI</span>
                    <br><br>

                    <a class="btn-green"
                       href="selesai.php?id=<?= $d['id'] ?>"
                       onclick="return confirm('Tandai surat ini sebagai SELESAI?')">
                        ✔ Selesaikan
                    </a>

                <?php } else { ?>

                    <span class="badge badge-green">SELESAI</span>

                <?php } ?>
            </td>

            <td>
                <a class="btn" href="detail_disposisi.php?id=<?= $d['id'] ?>">Detail</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>
