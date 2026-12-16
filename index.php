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
    <title>LEARNING - Platform Belajar Bahasa Inggris & Arab</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        .hero-box {
            background-color: #ffffff;
            border: 2px solid #d0e4ff;
            border-radius: 20px;
            padding: 40px 30px;
            margin-top: 25px;
        }
        .feature-card {
            background-color: #ffffff;
            border: 2px solid #e5effc;
            border-radius: 16px;
            padding: 22px;
            height: 100%;
            transition: transform 0.2s;
        }
        .feature-card:hover {
            transform: translateY(-4px);
            border-color: #1cb0f6;
        }
        .badge-lang {
            background-color: #e6f5ff;
            color: #1cb0f6;
            font-weight: 700;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 13px;
            display: inline-block;
            margin-bottom: 12px;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <a href="index.php" class="fw-bold fs-4 text-decoration-none" style="color: #1cb0f6;">LEARNING</a>
            <div class="d-flex gap-2">
                <a href="login.php" class="btn btn-outline-primary fw-bold px-3 py-2" style="border-radius: 12px; border-width: 2px; background: #fff; color: #1cb0f6; border-color: #1cb0f6;">Masuk</a>
                <a href="register.php" class="btn px-3 py-2">Daftar Gratis ! Tanpa di pungut biaya sepeser pun ✨</a>
            </div>
        </div>
    </nav>

    <div class="container" style="max-width: 900px;">

        <div class="hero-box text-center">
            <span class="badge-lang">Platform Pembelajaran 2 Bahasa asing</span>
            <h1 class="fw-bold mb-3" style="color: #2b3a4a; font-size: 2.1rem;">
                Belajar Bahasa <span style="color: #1cb0f6;">Inggris</span> & <span style="color: #1cb0f6;">Arab</span> Jadi Lebih Mudah dan Terarah
            </h1>
            <p class="text-secondary mx-auto mb-4" style="max-width: 640px; font-size: 16px; line-height: 1.6;">
                <strong>LEARNING</strong> adalah aplikasi web edukasi yang di buat untuk membantu pemula hingga tingkat mahir menguasai kosakata, tata bahasa, dan penyusunan kalimat melalui materi ringkas serta kuis interaktif bertahap yang ada dan juga di sediakan materi di setiap level yang ada di LEARNING.
            </p>
            <div class="d-flex justify-content-center flex-wrap gap-3">
                <a href="register.php" class="btn px-4 py-2 fs-6">Mulai Belajar Sekarang</a>
                <a href="login.php" class="btn px-4 py-2 fs-6" style="background-color: #ffffff; color: #1cb0f6; border: 2px solid #d0e4ff; border-bottom: 4px solid #d0e4ff;">Sudah Punya Akun</a>
            </div>
        </div>

        <div class="row g-3 mt-3">
            <div class="col-md-4">
                <div class="feature-card">
                    <h5 class="fw-bold mb-2" style="color: #1cb0f6;">1. Dua Pilihan Bahasa</h5>
                    <p class="text-secondary mb-0" style="font-size: 14px; line-height: 1.5;">
                        Tersedia 2 pembelajaran bahasa yang berbeda untuk <strong>Bahasa Inggris</strong> dan <strong>Bahasa Arab</strong> yang dapat dipilih secara bebas sesuai kebutuhan belajar pengguna LEARNING.
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <h5 class="fw-bold mb-2" style="color: #1cb0f6;">2. Kelas Pemula & Mahir</h5>
                    <p class="text-secondary mb-0" style="font-size: 14px; line-height: 1.5;">
                        Materi yang di berikan di susun secara bertahap mulai dari dasar (<em>Pemula</em>) hingga tingkat lanjutan (<em>Mahir</em>) dengan sistem buka level bertahap setelah lulus dari setiap level yang ada di LEARNING.
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <h5 class="fw-bold mb-2" style="color: #1cb0f6;">3. Kuis Interaktif & Nyawa</h5>
                    <p class="text-secondary mb-0" style="font-size: 14px; line-height: 1.5;">
                        Dengan adanya 3 variasi latihan soal yang berbeda yaitu (Pilihan Ganda, Susun Kata, dan Isian) dengan adanya sistem 3 nyawa untuk menguji pemahaman di setiap level ada.
                    </p>
                </div>
            </div>
        </div>

        <div class="text-center text-muted mt-4 mb-4" style="font-size: 13px;">
        <strong>LEARNING</strong> Web Belajar Bahasa Inggris & Bahasa Arab.
        </div>

    </div>

</body>
</html>