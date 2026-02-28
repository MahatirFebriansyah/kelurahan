<?php
session_start();

if(isset($_POST['username'])){
    if($_POST['username'] == "kasie" && $_POST['password'] == "kasie123"){
        $_SESSION['kasi_logged'] = true;
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Login Kepala Seksi</title>

<style>
    body {
        margin: 0;
        padding: 0;
        height: 100vh;
        background: linear-gradient(135deg, #1a57d8, #6db5ff);
        display: flex;
        justify-content: center;
        align-items: center;
        font-family: Arial, sans-serif;
    }

    .login-box {
        width: 350px;
        background: white;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.2);
        animation: fadeIn .7s ease;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    h2 {
        text-align: center;
        color: #1a57d8;
        margin-bottom: 25px;
        font-size: 24px;
    }

    label {
        font-size: 14px;
        font-weight: bold;
        color: #333;
    }

    input {
        width: 250px;
        padding: 10px;
        margin-top: 5px;
        margin-bottom: 18px;
        border: 1px solid #ccc;
        border-radius: 6px;
        font-size: 14px;
    }

    input:focus {
        border-color: #1a57d8;
        outline: none;
        box-shadow: 0 0 5px rgba(26,87,216,0.4);
    }

    button {
        width: 100%;
        padding: 12px;
        background: #1a57d8;
        color: white;
        border: none;
        border-radius: 6px;
        font-size: 16px;
        cursor: pointer;
        transition: .2s;
    }

    button:hover {
        background: #0d3fad;
    }

    .error {
        color: red;
        text-align: center;
        margin-top: 10px;
        font-size: 14px;
    }
</style>
</head>

<body>

<div class="login-box">
    <h2>Login Kepala Seksi</h2>

    <form method="POST">
        <label>Username</label>
        <input type="text" name="username" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit">Masuk</button>
    </form>

    <?php if(isset($error)): ?>
        <p class="error"><?= $error ?></p>
    <?php endif; ?>
</div>

</body>
</html>
