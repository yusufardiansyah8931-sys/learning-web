<?php
session_start();
require 'config.php';
$db = new Database();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

$user_id   = (int)$_SESSION['user_id'];
$materi_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$materi = $db->get('materi', ['id' => $materi_id]);
if (!$materi) {
    header("Location: pilih_bahasa.php");
    exit;
}

$bahasa = $materi['bahasa'];
$kelas  = $materi['kelas'];

$prog = $db->get('progres_user', [
    'user_id' => $user_id,
    'bahasa'  => $bahasa,
    'kelas'   => $kelas
]);
$level_terbuka = $prog ? (int)$prog['level_terbuka'] : 1;

if ((int)$materi['nomor_level'] > $level_terbuka) {
    header("Location: jalur_belajar.php?bahasa=" . urlencode($bahasa) . "&kelas=" . urlencode($kelas));
    exit;
}

$jumlah_soal = $db->countWhere('kuis', ['materi_id' => $materi_id]);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Materi - <?php echo htmlspecialchars($materi['judul']); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar">
        <div class="container-fluid">
            <a href="pilih_bahasa.php" class="fw-bold fs-5 text-decoration-none" style="color: #1cb0f6;">LEARNING</a>
            <a href="jalur_belajar.php?bahasa=<?php echo urlencode($bahasa); ?>&kelas=<?php echo urlencode($kelas); ?>" class="text-decoration-none fw-bold" style="font-size: 14px; color: #1cb0f6;">← Daftar Level</a>
        </div>
    </nav>

    <div class="container">
        <div class="box">
            <h4 class="fw-bold mb-3" style="color: #1cb0f6;"><?php echo htmlspecialchars($materi['judul']); ?></h4>
            <div class="p-3 bg-light border rounded mb-3" style="line-height: 1.6;">
                <?php echo $materi['konten']; ?>
            </div>

            <p class="text-muted" style="font-size: 13px;">
                <b>Ketentuan Kuis:</b> Jumlah <?php echo $jumlah_soal; ?> soal, bekal 3 nyawa. Minimal 5 benar & sisa minimal 2 nyawa untuk membuka level berikutnya.
            </p>

            <?php if ($jumlah_soal > 0) : ?>
                <a href="kuis.php?materi_id=<?php echo $materi_id; ?>&reset=1" class="btn">Mulai Kerjakan Kuis</a>
            <?php else : ?>
                <p class="text-muted fst-italic mb-0">Belum ada soal kuis untuk materi ini.</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>