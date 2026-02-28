<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Home - Sistem Disposisi Kelurahan</title>

    <style>
        body {
            margin:0;
            font-family:Arial, Helvetica, sans-serif;
            background:#f5f5f5;
        }

        /* TOPBAR */
        .topbar {
            background:#1a57d8;
            color:white;
            padding:15px 20px;
            font-size:18px;
            font-weight:bold;
        }

        /* LAYOUT UTAMA */
        .container {
            display:flex;
            height:calc(100vh - 60px);
        }

        /* SIDEBAR */
        .sidebar {
            width: 260px;
            background:white;
            border-right:2px solid #dcdcdc;
            padding:25px;
        }

        .sidebar h3 {
            margin-top:0;
            border-bottom:2px solid #1a57d8;
            padding-bottom:12px;
            font-size:22px;
            color:#1a57d8;
        }

        .menu-item {
            margin:18px 0;
            font-size:18px;
            cursor:pointer;
            padding:10px;
            border-radius:6px;
            transition:0.2s;
        }

        .menu-item:hover {
            background:#1a57d8;
            color:white;
            padding-left:15px;
        }

        /* CONTENT */
        .content {
            flex-grow:1;
            background:#e8f0ff;
            display:flex;
            justify-content:space-between;
            align-items:center;
            padding:60px;
        }

        .welcome-text {
            font-size:65px;
            font-weight:bold;
            color:#1a57d8;
            line-height:75px;
        }

        .img-box img {
            width:460px;
            border-radius:15px;
            box-shadow:0 4px 12px rgba(0,0,0,0.3);
        }

    </style>
</head>
<body>

<div class="topbar">Sistem Informasi Disposisi Kelurahan</div>

<div class="container">

    <!-- SIDEBAR -->
    <div class="sidebar">
        <h3>Login Sebagai</h3>

        <div class="menu-item" onclick="location.href='admin/login.php'">Admin</div>
        <div class="menu-item" onclick="location.href='lurah/login.php'">Lurah</div>
        <div class="menu-item" onclick="location.href='sekretaris/login.php'">Sekretaris</div>
        <div class="menu-item" onclick="location.href='kasi/login.php'">Kepala Seksi</div>
    </div>

    <!-- CONTENT -->
    <div class="content">
        <div class="welcome-text">Selamat <br> Datang</div>

        <div class="img-box">
            <img src="./image/kelurahan.png">
        </div>
    </div>

</div>

</body>
</html>
