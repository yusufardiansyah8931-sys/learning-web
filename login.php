<?php
session_start();
require 'config.php';
$db = new Database();

if (isset($_SESSION['login'])) {
    header("Location: " . ($_SESSION['role'] == 'admin' ? "admin_dashboard.php" : "pilih_bahasa.php"));
    exit;
}

if (isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $data_user = $db->get('users', ['username' => $username]);
    if ($data_user && password_verify($password, $data_user['password'])) {
        $_SESSION['login']   = true;
        $_SESSION['user_id'] = $data_user['id'];
        $_SESSION['nama']    = $data_user['nama'];
        $_SESSION['role']    = $data_user['role'];

        header("Location: " . ($data_user['role'] == 'admin' ? "admin_dashboard.php" : "pilih_bahasa.php"));
        exit;
    }
    $error = true;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - LEARNING</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar">
        <div class="container-fluid">
            <span class="fw-bold text-primary fs-5">LEARNING - WEB Belajar 2 Bahasa</span>
        </div>
    </nav>

    <div class="container" style="max-width: 420px; margin-top: 50px;">
        <div class="box">
            <h3 class="mb-3 fw-bold" style="color: #1cb0f6;">Login Pengguna</h3>
            <?php if (isset($error)) : ?>
                <div class="alert alert-danger py-2">Yah ! username atau password kamu ada yang salah, coba lagi ya !</div>
            <?php endif; ?>
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Username kamu</label>
                    <input type="text" name="username" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password kamu</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button type="submit" name="login" class="btn w-100">Masuk</button>
            </form>
            <p class="mt-3 mb-0 text-center" style="font-size: 13px;">
                Belum punya akun di LEARNING ? <a href="register.php" class="fw-bold text-decoration-none" style="color: #1cb0f6;">Langsung daftar di sini sekarang juga ya !</a>
            </p>
        </div>
    </div>
</body>
</html>