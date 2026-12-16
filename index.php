<?php
session_start();

if (isset($_SESSION['login'])) {
    if ($_SESSION['role'] === 'admin') {
        header("Location: admin_dashboard.php");
    } else {
        header("Location: pilih_bahasa.php");
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LEARNING - Web Belajar Bahasa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <nav class="navbar">
        <div class="container">
            <a href="index.php" class="fw-bold fs-4 text-decoration-none" style="color: #1cb0f6;">LEARNING</a>
            <div>
                <a href="login.php" class="me-3 text-decoration-none fw-bold" style="color: #1cb0f6;">Login</a>
                <a href="register.php" class="btn px-3 py-1">Daftar</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4" style="max-width: 720px;">
        <div class="card p-4">
            <h3 class="fw-bold mb-2" style="color: #1cb0f6;">Selamat Datang di Website LEARNING</h3>
            <p class="text-secondary">
                Website ini adalah media pembelajaran sederhana untuk belajar dasar-dasar <strong>Bahasa Inggris</strong> dan <strong>Bahasa Arab</strong> secara bertahap melalui materi bacaan dan latihan kuis.
            </p>

            <hr>

            <h6 class="fw-bold mb-2">Fitur yang tersedia di website ini:</h6>
            <ul class="text-secondary mb-4">
                <li class="mb-1"><strong>Pilihan Bahasa:</strong> Bisa memilih belajar Bahasa Inggris atau Bahasa Arab.</li>
                <li class="mb-1"><strong>Tingkatan Kelas:</strong> Tersedia level Pemula dan Mahir yang terbuka secara bertahap sesuai perkembangan belajar di LEARNING.</li>
                <li class="mb-1"><strong>Materi & Kuis:</strong> Setiap level berisi rangkuman kosakata dan soal latihan untuk menguji pemahaman.</li>
            </ul>

            <div class="d-flex gap-2">
                <a href="login.php" class="btn px-4">Masuk Sekarang</a>
                <a href="register.php" class="btn px-4" style="background-color: #ffffff; color: #1cb0f6; border: 2px solid #1cb0f6; border-bottom: 4px solid #1cb0f6;">Buat Akun Baru</a>
            </div>
        </div>

        <p class="text-center text-muted mt-3" style="font-size: 13px;">
            LEARNING - Web Belajar Bahasa.
        </p>
    </div>

</body>
</html>
