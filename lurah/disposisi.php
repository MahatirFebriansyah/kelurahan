<?php
session_start();
if(!isset($_SESSION['lurah_logged'])){
    header("Location: login.php");
    exit;
}

include "../koneksi.php";

$id_surat = $_GET['id'];
$q = mysqli_query($conn, "SELECT * FROM surat_masuk WHERE id='$id_surat'");
$data = mysqli_fetch_assoc($q);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Form Disposisi</title>

<style>
body { margin:0; font-family: Arial; background:#f0f0f0; }

/* Sidebar */
.sidebar {
    width: 220px; height: 100vh; background: #1a57d8; color:white;
    position: fixed; top: 0; left: 0; padding-top: 20px;
}
.sidebar h3 { text-align:center; margin-bottom:25px; }
.sidebar a { display:block; padding:12px 20px; color:white; text-decoration:none; }
.sidebar a:hover { background:#003fad; }

/* Content */
.content { margin-left: 240px; padding: 20px; display:flex; justify-content:center; }

.form-box {
    background:white; width: 550px; padding: 35px;
    border-radius:12px; box-shadow:0 3px 10px rgba(0,0,0,0.2);
}

input, textarea, select {
    width:100%; padding:12px; margin-top:12px;
    border:1px solid #ccc; border-radius:6px;
}

button {
    width:100%; padding:12px; margin-top:18px;
    background:#1a57d8; color:white; border:none;
    border-radius:6px; cursor:pointer; font-size:16px;
}
button:hover { background:#0d46a0; }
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
<div class="form-box">

    <h2 style="text-align:center;">Disposisi Surat</h2>

    <form action="proses_disposisi.php" method="POST">
        <input type="hidden" name="id_surat" value="<?= $data['id'] ?>">

        <label>Dari:</label>
        <input type="text" value="<?= $data['dari'] ?>" readonly>

        <label>Nomor Surat:</label>
        <input type="text" name="nomor_surat" required>

        <label>Kepada:</label>
        <select name="kepada" required>
            <option value="">-- Pilih Tujuan --</option>
            <option value="sekretaris">Sekretaris</option>

            <!-- Tambahan Kasi -->
            <option value="kasi_pemerintahan">Kasi Pemerintahan</option>
            <option value="kasi_kesra">Kasi KesRa</option>
            <option value="kasi_ekbang">Kasi EkBang</option>
        </select>

        <label>Catatan:</label>
        <textarea name="catatan" required></textarea>

        <button type="submit">Kirim Disposisi</button>
    </form>

</div>
</div>

</body>
</html>
