<?php
session_start();
require 'config.php';
$db = new Database();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

$user_id = (int)$_SESSION['user_id'];
$bahasa  = isset($_GET['bahasa']) ? $_GET['bahasa'] : 'Inggris';
$kelas   = isset($_GET['kelas']) ? $_GET['kelas'] : 'pemula';

$prog = $db->get('progres_user', [
    'user_id' => $user_id,
    'bahasa'  => $bahasa,
    'kelas'   => $kelas
]);

if (!$prog) {
    $db->insert('progres_user', [
        'user_id'       => $user_id,
        'kelas'         => $kelas,
        'bahasa'        => $bahasa,
        'level_terbuka' => 1
    ]);
    $level_terbuka = 1;
} else {
    $level_terbuka = (int)$prog['level_terbuka'];
}

$daftar_materi = $db->sql("SELECT * FROM materi WHERE bahasa = '$bahasa' AND kelas = '$kelas' ORDER BY nomor_level ASC");
$total_level   = count($daftar_materi);
$sudah_tamat   = ($total_level > 0 && $level_terbuka > $total_level);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Materi - LEARNING</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar">
        <div class="container-fluid">
            <a href="pilih_bahasa.php" class="fw-bold fs-5 text-decoration-none" style="color: #1cb0f6;">LEARNING</a>
            <a href="logout.php" class="text-danger fw-bold text-decoration-none" style="font-size: 14px;">Logout</a>
        </div>
    </nav>

    <div class="container">
        <div class="box">
            <h4 class="fw-bold mb-1">Kurikulum Bahasa <?php echo htmlspecialchars($bahasa); ?> (Kelas <?php echo ucfirst($kelas); ?>)</h4>
            <a href="pilih_bahasa.php" class="text-secondary text-decoration-none" style="font-size: 13px;">← Ganti Bahasa / Kelas</a>

            <?php if ($sudah_tamat) : ?>
                <div class="alert alert-success mt-3 mb-0">
                    <b>Selamat!</b> Kamu telah menyelesaikan seluruh materi dan kuis pada kelas ini.
                </div>
            <?php endif; ?>

            <table class="table table-bordered mt-3 mb-0">
                <thead>
                    <tr>
                        <th style="width: 90px;">Level</th>
                        <th>Judul Materi</th>
                        <th style="width: 120px;">Status</th>
                        <th style="width: 100px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($daftar_materi as $m) : ?>
                        <?php $no = (int)$m['nomor_level']; ?>
                        <tr>
                            <td>Level <?php echo $no; ?></td>
                            <td><?php echo htmlspecialchars($m['judul']); ?></td>
                            <td>
                                <?php if ($no < $level_terbuka) : ?>
                                    <span class="badge bg-success">Selesai</span>
                                <?php elseif ($no == $level_terbuka) : ?>
                                    <span class="badge bg-primary">Terbuka</span>
                                <?php else : ?>
                                    <span class="badge bg-secondary">Terkunci</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($no <= $level_terbuka) : ?>
                                    <a href="belajar.php?id=<?php echo $m['id']; ?>" class="btn py-1 px-3" style="font-size: 12px;">Buka</a>
                                <?php else : ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>