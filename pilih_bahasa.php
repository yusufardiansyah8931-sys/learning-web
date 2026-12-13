<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
$bahasa_dipilih = isset($_GET['bahasa']) ? $_GET['bahasa'] : '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Bahasa - LEARNING</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar">
        <div class="container-fluid">
            <a href="pilih_bahasa.php" class="fw-bold fs-5 text-decoration-none" style="color: #1cb0f6;">LEARNING</a>
            <div>
                <span class="me-3 text-secondary" style="font-size: 14px;">Halo, <?php echo htmlspecialchars($_SESSION['nama']); ?></span>
                <a href="logout.php" class="text-danger fw-bold text-decoration-none" style="font-size: 14px;">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="box">
            <?php if ($bahasa_dipilih == '') : ?>
                <h4 class="fw-bold mb-2">Langkah 1: Pilih Bahasa Pembelajaran</h4>
                <p class="text-muted">Silakan pilih bahasa yang ingin kamu pelajari di LEARNING:</p>
                <a href="pilih_bahasa.php?bahasa=Inggris" class="btn me-2">Bahasa Inggris</a>
                <a href="pilih_bahasa.php?bahasa=Arab" class="btn">Bahasa Arab</a>
            <?php else : ?>
                <h4 class="fw-bold mb-2">Langkah 2: Pilih Tingkat Kelas ( Bahasa <?php echo htmlspecialchars($bahasa_dipilih); ?> )</h4>
                <p class="text-muted">Pilih kelas sesuai tingkat pemahaman dan Kemampuan kamu saat ini:</p>
                <a href="jalur_belajar.php?bahasa=<?php echo urlencode($bahasa_dipilih); ?>&kelas=pemula" class="btn me-2">Kelas Aku Pemula</a>
                <a href="jalur_belajar.php?bahasa=<?php echo urlencode($bahasa_dipilih); ?>&kelas=mahir" class="btn">Kelas Aku Hebat ( Mahir )</a>
                <div class="mt-3">
                    <a href="pilih_bahasa.php" class="text-secondary text-decoration-none" style="font-size: 13px;"><- Kembali ke menu pilih bahasa</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>