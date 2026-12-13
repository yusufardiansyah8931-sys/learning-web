<?php
session_start();
require 'config.php';
$db = new Database();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

$user_id   = (int)$_SESSION['user_id'];
$materi_id = isset($_GET['materi_id']) ? (int)$_GET['materi_id'] : 0;

$materi = $db->get('materi', ['id' => $materi_id]);
if (!$materi) {
    header("Location: pilih_bahasa.php");
    exit;
}
$bahasa = $materi['bahasa'];
$kelas  = $materi['kelas'];

if (isset($_GET['reset']) || !isset($_SESSION['kuis']) || $_SESSION['kuis']['materi_id'] != $materi_id) {
    $daftar_soal = $db->sql("SELECT * FROM kuis WHERE materi_id = '$materi_id' ORDER BY id ASC LIMIT 10");

    $_SESSION['kuis'] = [
        'materi_id'   => $materi_id,
        'soal'        => $daftar_soal,
        'index'       => 0,
        'nyawa'       => 3,
        'benar'       => 0,
        'feedback'    => null,
        'kunci_benar' => ''
    ];

    header("Location: kuis.php?materi_id=" . $materi_id);
    exit;
}

$kuis       = &$_SESSION['kuis'];
$total_soal = count($kuis['soal']);

function bersihkan_teks($teks) {
    $teks = strtolower(trim($teks));
    $teks = rtrim($teks, '?.!,');
    return preg_replace('/\s+/', ' ', $teks);
}

if (isset($_POST['cek_jawaban']) && $kuis['feedback'] === null) {
    $soal_sekarang = $kuis['soal'][$kuis['index']];
    $jawaban_user  = $_POST['jawaban'] ?? '';
    $kunci         = $soal_sekarang['jawaban_benar'];

    if (bersihkan_teks($jawaban_user) === bersihkan_teks($kunci)) {
        $kuis['benar'] += 1;
        $kuis['feedback'] = 'benar';
    } else {
        $kuis['nyawa'] -= 1;
        $kuis['feedback'] = 'salah';
        $kuis['kunci_benar'] = $kunci;
    }
}

if (isset($_POST['lanjut_soal']) && $kuis['feedback'] !== null) {
    $kuis['index'] += 1;
    $kuis['feedback'] = null;
    $kuis['kunci_benar'] = '';
}

$game_over = ($kuis['nyawa'] <= 0);
$selesai   = ($kuis['index'] >= $total_soal && $total_soal > 0);
$lulus     = false;

if ($selesai && !$game_over && $kuis['benar'] >= 5 && $kuis['nyawa'] >= 2) {
    $lulus = true;
    $level_sekarang = (int)$materi['nomor_level'];
    $level_berikut  = $level_sekarang + 1;
    $db->save(
        'progres_user',
        ['level_terbuka' => $level_berikut],
        ['user_id' => $user_id, 'bahasa' => $bahasa, 'kelas' => $kelas, 'level_terbuka' => $level_sekarang]
    );
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kuis - <?php echo htmlspecialchars($materi['judul']); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        .answer-line {
            min-height: 54px;
            background-color: #f8fbff;
            border: 2px dashed #1cb0f6;
            border-radius: 12px;
            padding: 10px;
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 16px;
        }
        .word-bank {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 20px;
        }
        .word-chip {
            background-color: #ffffff;
            border: 2px solid #d0e4ff;
            border-bottom: 4px solid #d0e4ff;
            border-radius: 10px;
            padding: 8px 14px;
            font-size: 15px;
            font-weight: 700;
            color: #3c3c3c;
            cursor: pointer;
            user-select: none;
        }
        .word-chip:hover {
            border-color: #1cb0f6;
            background-color: #eef7ff;
        }
        .word-chip.used {
            opacity: 0.35;
            pointer-events: none;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="container-fluid">
            <span class="fw-bold" style="color: #1cb0f6;">Kuis: <?php echo htmlspecialchars($materi['judul']); ?></span>
            <span class="badge bg-danger fs-6">Nyawa: <?php echo max(0, $kuis['nyawa']); ?></span>
        </div>
    </nav>

    <div class="container">
        <div class="box">
            <?php if ($game_over || $selesai) : ?>
                <?php if ($lulus) : ?>
                    <div class="alert alert-success">
                        <h5 class="fw-bold">Selamat! Kamu Lulus Kuis Ini</h5>
                        <p class="mb-0">Jawaban Benar: <b><?php echo $kuis['benar']; ?> / <?php echo $total_soal; ?></b> | Sisa Nyawa: <b><?php echo $kuis['nyawa']; ?></b></p>
                    </div>
                    <a href="jalur_belajar.php?bahasa=<?php echo urlencode($bahasa); ?>&kelas=<?php echo urlencode($kelas); ?>" class="btn">Kembali ke Daftar Level</a>
                <?php else : ?>
                    <div class="alert alert-danger">
                        <h5 class="fw-bold"><?php echo $game_over ? 'Nyawa Habis!' : 'Belum Lulus'; ?></h5>
                        <p class="mb-1">Jawaban Benar: <b><?php echo $kuis['benar']; ?> / <?php echo $total_soal; ?></b> | Sisa Nyawa: <b><?php echo max(0, $kuis['nyawa']); ?></b></p>
                        <small>Syarat lulus: minimal 5 benar dan sisa minimal 2 nyawa.</small>
                    </div>
                    <a href="kuis.php?materi_id=<?php echo $materi_id; ?>&reset=1" class="btn me-2">Ulangi Kuis</a>
                    <a href="belajar.php?id=<?php echo $materi_id; ?>" class="btn btn-secondary">Baca Materi</a>
                <?php endif; ?>

            <?php else : ?>
                <?php $soal = $kuis['soal'][$kuis['index']]; ?>
                <p class="text-muted mb-1" style="font-size: 13px;">Soal <?php echo ($kuis['index'] + 1); ?> dari <?php echo $total_soal; ?></p>
                <h5 class="fw-bold mb-3"><?php echo htmlspecialchars($soal['pertanyaan']); ?></h5>

                <?php if ($kuis['feedback'] === null) : ?>
                    <form method="POST">
                        <?php if ($soal['tipe_soal'] == 'pilgan') : ?>
                            <?php foreach (['opsi_a', 'opsi_b', 'opsi_c', 'opsi_d'] as $kolom) : ?>
                                <?php if (!empty($soal[$kolom])) : ?>
                                    <label class="d-block fw-normal mb-2 p-2 border rounded" style="cursor: pointer;">
                                        <input type="radio" name="jawaban" value="<?php echo htmlspecialchars($soal[$kolom]); ?>" required>
                                        <?php echo htmlspecialchars($soal[$kolom]); ?>
                                    </label>
                                <?php endif; ?>
                            <?php endforeach; ?>

                        <?php elseif (!empty($soal['kata_acak'])) : ?>
                            <p class="text-muted mb-2" style="font-size: 13px;">Klik kata di bawah untuk menyusun jawaban (klik di kotak atas untuk membatalkan):</p>
                            <div class="answer-line" id="kotakJawaban"></div>
                            <input type="hidden" name="jawaban" id="inputSusunKata" required>
                            
                            <div class="word-bank" id="bankKata">
                                <?php
                                    $kata_list = explode('|', $soal['kata_acak']);
                                    foreach ($kata_list as $idx => $kata) :
                                ?>
                                    <div class="word-chip" data-idx="<?php echo $idx; ?>" onclick="pilihKata(this)">
                                        <?php echo htmlspecialchars(trim($kata)); ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>

                        <?php else : ?>
                            <div class="mb-3">
                                <input type="text" name="jawaban" class="form-control" placeholder="Tulis jawabanmu di sini..." autocomplete="off" required>
                            </div>
                        <?php endif; ?>

                        <button type="submit" name="cek_jawaban" class="btn mt-2">Periksa Jawaban</button>
                    </form>
                <?php else : ?>
                    <?php if ($kuis['feedback'] == 'benar') : ?>
                        <div class="alert alert-success">Jawaban kamu benar!</div>
                    <?php else : ?>
                        <div class="alert alert-danger">Jawaban salah. Kunci jawaban: <b><?php echo htmlspecialchars($kuis['kunci_benar']); ?></b></div>
                    <?php endif; ?>
                    <form method="POST">
                        <button type="submit" name="lanjut_soal" class="btn">Soal Berikutnya →</button>
                    </form>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>

    <script>
        let susunan = [];
        function pilihKata(el) {
            if (el.classList.contains('used')) return;
            el.classList.add('used');
            susunan.push({ idx: el.getAttribute('data-idx'), teks: el.innerText.trim() });
            renderJawaban();
        }
        function hapusKata(posisi) {
            const item = susunan[posisi];
            susunan.splice(posisi, 1);
            const chipAsli = document.querySelector('.word-chip[data-idx="' + item.idx + '"]');
            if (chipAsli) chipAsli.classList.remove('used');
            renderJawaban();
        }
        function renderJawaban() {
            const wadah = document.getElementById('kotakJawaban');
            const inputHidden = document.getElementById('inputSusunKata');
            if (!wadah) return;
            wadah.innerHTML = '';
            susunan.forEach((item, i) => {
                const btn = document.createElement('div');
                btn.className = 'word-chip';
                btn.innerText = item.teks;
                btn.onclick = () => hapusKata(i);
                wadah.appendChild(btn);
            });
            inputHidden.value = susunan.map(item => item.teks).join(' ');
        }
    </script>
</body>
</html>