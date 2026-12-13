<?php
session_start();
require 'config.php';
$db = new Database();

if (isset($_SESSION['login'])) {
    header("Location: " . ($_SESSION['role'] == 'admin' ? "admin_dashboard.php" : "pilih_bahasa.php"));
    exit;
}

if (isset($_POST['register'])) {
    $nama     = trim($_POST['nama']);
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if ($db->countWhere('users', ['username' => $username]) > 0) {
        $error = "Yah... username yang kamu pakai sudah dipake, coba pilih username lain ya!";
    } else {
        $simpan = $db->insert('users', [
            'nama'     => $nama,
            'username' => $username,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'role'     => 'user'
        ]);

        if ($simpan) {
            $sukses = "Yay ! Pendaftaran berhasil! Silakan login menggunakan akun baru kamu.";
        } else {
            $error = "Yah ada kesalahan saat mendaftar, coba lagi ya.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - LEARNING</title>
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
            <h3 class="mb-3 fw-bold" style="color: #1cb0f6;">Daftar Akun Baru kamu</h3>
            <?php if (isset($error)) : ?>
                <div class="alert alert-danger py-2"><?php echo $error; ?></div>
            <?php endif; ?>
            <?php if (isset($sukses)) : ?>
                <div class="alert alert-success py-2">
                    <?php echo $sukses; ?><br>
                    <a href="login.php" class="fw-bold">Klik di sini untuk Login</a>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Nama Lengkap kamu</label>
                    <input type="text" name="nama" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Username kamu</label>
                    <input type="text" name="username" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password kamu</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button type="submit" name="register" class="btn w-100">Daftar Sekarang</button>
            </form>
            <p class="mt-3 mb-0 text-center" style="font-size: 13px;">
                Sudah punya akun di LEARNING ? <a href="login.php" class="fw-bold text-decoration-none" style="color: #1cb0f6;">Langsung login di sini ya !</a>
            </p>
        </div>
    </div>
</body>
</html>