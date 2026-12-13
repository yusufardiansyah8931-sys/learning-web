<?php
session_start();
require 'config.php';
$db = new Database();

if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$pesan = '';
$tab_aktif = isset($_GET['tab']) ? $_GET['tab'] : 'materi pembelajaran LEARNING';

if (isset($_POST['simpan_materi'])) {
    $data_materi = [
        'bahasa'      => $_POST['bahasa'],
        'kelas'       => $_POST['kelas'],
        'nomor_level' => (int)$_POST['nomor_level'],
        'judul'       => $_POST['judul'],
        'konten'      => nl2br($_POST['konten'])
    ];

    if (!empty($_POST['id_materi'])) {
        $db->save('materi', $data_materi, ['id' => (int)$_POST['id_materi']]);
        $pesan = "Materi pembelajaran berhasil diperbarui ( Update ) !";
    } else {
        $db->insert('materi', $data_materi);
        $pesan = "Materi pembelajaran baru berhasil ditambahkan ( Create ) !";
    }
    $tab_aktif = 'materi';
}

if (isset($_GET['hapus_materi'])) {
    $id_hapus = (int)$_GET['hapus_materi'];
    $db->del('kuis', ['materi_id' => $id_hapus]);
    $db->del('materi', ['id' => $id_hapus]);
    header("Location: admin_dashboard.php?tab=materi&status=dihapus");
    exit;
}

$edit_materi = null;
if (isset($_GET['edit_materi'])) {
    $edit_materi = $db->get('materi', ['id' => (int)$_GET['edit_materi']]);
    $tab_aktif = 'materi';
}

if (isset($_POST['simpan_kuis'])) {
    $data_kuis = [
        'materi_id'     => (int)$_POST['materi_id'],
        'tipe_soal'     => $_POST['tipe_soal'],
        'pertanyaan'    => $_POST['pertanyaan'],
        'opsi_a'        => $_POST['opsi_a'] ?? '',
        'opsi_b'        => $_POST['opsi_b'] ?? '',
        'opsi_c'        => $_POST['opsi_c'] ?? '',
        'opsi_d'        => $_POST['opsi_d'] ?? '',
        'kata_acak'     => $_POST['kata_acak'] ?? '',
        'jawaban_benar' => $_POST['jawaban_benar']
    ];

    if (!empty($_POST['id_kuis'])) {
        $db->save('kuis', $data_kuis, ['id' => (int)$_POST['id_kuis']]);
        $pesan = "Soal kuis berhasil diperbarui ( Update ) !";
    } else {
        $db->insert('kuis', $data_kuis);
        $pesan = "Soal kuis baru berhasil ditambahkan ( Create ) !";
    }
    $tab_aktif = 'kuis';
}

if (isset($_GET['hapus_kuis'])) {
    $db->del('kuis', ['id' => (int)$_GET['hapus_kuis']]);
    header("Location: admin_dashboard.php?tab=kuis&status=dihapus");
    exit;
}

$edit_kuis = null;
if (isset($_GET['edit_kuis'])) {
    $edit_kuis = $db->get('kuis', ['id' => (int)$_GET['edit_kuis']]);
    $tab_aktif = 'kuis';
}

$daftar_materi = $db->sql("SELECT * FROM materi ORDER BY bahasa ASC, kelas ASC, nomor_level ASC");
$daftar_kuis   = $db->sql("SELECT kuis.*, materi.judul AS judul_materi, materi.bahasa, materi.kelas 
                           FROM kuis JOIN materi ON kuis.materi_id = materi.id ORDER BY kuis.id DESC");
$daftar_users  = $db->sql("SELECT id, nama, username, role FROM users ORDER BY id ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - LEARNING</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        .tab-btn {
            padding: 9px 16px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 700;
            font-size: 14px;
            background-color: #ffffff;
            color: #1cb0f6;
            border: 2px solid #d0e4ff;
            display: inline-block;
        }
        .tab-btn.active {
            background-color: #1cb0f6;
            color: #ffffff;
            border-color: #1cb0f6;
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <div class="container-fluid">
            <span class="fw-bold fs-5" style="color: #1cb0f6;">LEARNING - Panel Admin</span>
            <div>
                <span class="me-3 text-secondary" style="font-size: 14px;"><?php echo htmlspecialchars($_SESSION['nama']); ?></span>
                <a href="logout.php" class="text-danger fw-bold text-decoration-none" style="font-size: 14px;">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container" style="max-width: 920px;">

        <?php if ($pesan != '') : ?>
            <div class="alert alert-success py-2"><?php echo $pesan; ?></div>
        <?php endif; ?>
        <?php if (isset($_GET['status'])) : ?>
            <div class="alert alert-success py-2">Data berhasil dihapus.</div>
        <?php endif; ?>

        <div class="d-flex flex-wrap gap-2 mb-3">
            <a href="admin_dashboard.php?tab=materi" class="tab-btn <?php echo ($tab_aktif == 'materi') ? 'active' : ''; ?>">1. Kelola Materi</a>
            <a href="admin_dashboard.php?tab=kuis" class="tab-btn <?php echo ($tab_aktif == 'kuis') ? 'active' : ''; ?>">2. Kelola Soal Kuis</a>
            <a href="admin_dashboard.php?tab=users" class="tab-btn <?php echo ($tab_aktif == 'users') ? 'active' : ''; ?>">3. Data Pengguna</a>
        </div>

        <?php if ($tab_aktif == 'materi') : ?>
            <div class="box">
                <h5 class="fw-bold mb-3" style="color: #1cb0f6;">
                    <?php echo $edit_materi ? 'Edit Materi Pembelajaran' : 'Tambah Materi Baru'; ?>
                </h5>
                <form method="POST">
                    <input type="hidden" name="id_materi" value="<?php echo $edit_materi['id'] ?? ''; ?>">
                    <div class="row g-2 mb-2">
                        <div class="col-md-4">
                            <label class="form-label">Bahasa</label>
                            <select name="bahasa" class="form-select" required>
                                <option value="Inggris" <?php echo (($edit_materi['bahasa'] ?? '') == 'Inggris') ? 'selected' : ''; ?>>Bahasa Inggris</option>
                                <option value="Arab" <?php echo (($edit_materi['bahasa'] ?? '') == 'Arab') ? 'selected' : ''; ?>>Bahasa Arab</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Kelas</label>
                            <select name="kelas" class="form-select" required>
                                <option value="pemula" <?php echo (($edit_materi['kelas'] ?? '') == 'pemula') ? 'selected' : ''; ?>>Pemula</option>
                                <option value="mahir" <?php echo (($edit_materi['kelas'] ?? '') == 'mahir') ? 'selected' : ''; ?>>Mahir</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Level Ke-</label>
                            <input type="text" name="nomor_level" class="form-control" value="<?php echo $edit_materi['nomor_level'] ?? ''; ?>" placeholder="Contoh: 1" required>
                        </div>
                    </div>

                    <div class="mb-2">
                        <label class="form-label">Judul Materi</label>
                        <input type="text" name="judul" class="form-control" value="<?php echo htmlspecialchars($edit_materi['judul'] ?? ''); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Isi Penjelasan Materi</label>
                        <textarea name="konten" rows="4" class="form-control" required><?php echo htmlspecialchars(strip_tags($edit_materi['konten'] ?? '')); ?></textarea>
                    </div>

                    <button type="submit" name="simpan_materi" class="btn">
                        <?php echo $edit_materi ? 'Update Materi' : 'Simpan Materi'; ?>
                    </button>
                    <?php if ($edit_materi) : ?>
                        <a href="admin_dashboard.php?tab=materi" class="btn btn-secondary ms-2">Batal Edit</a>
                    <?php endif; ?>
                </form>

                <hr class="my-4">
                <h6 class="fw-bold">Daftar Materi Tersimpan</h6>
                <div class="table-responsive">
                    <table class="table table-bordered align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Jalur</th>
                                <th>Level</th>
                                <th>Judul Materi</th>
                                <th style="width: 140px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($daftar_materi as $m) : ?>
                                <tr>
                                    <td><?php echo $m['bahasa']; ?> (<?php echo ucfirst($m['kelas']); ?>)</td>
                                    <td>Level <?php echo $m['nomor_level']; ?></td>
                                    <td><?php echo htmlspecialchars($m['judul']); ?></td>
                                    <td>
                                        <a href="admin_dashboard.php?tab=materi&edit_materi=<?php echo $m['id']; ?>" class="btn btn-warning py-1 px-2 text-dark" style="font-size: 12px; border-bottom-color: #d39e00;">Edit</a>
                                        <a href="admin_dashboard.php?hapus_materi=<?php echo $m['id']; ?>" class="btn btn-danger py-1 px-2" style="font-size: 12px;" onclick="return confirm('Hapus materi ini beserta semua soalnya?')">Hapus</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        <?php elseif ($tab_aktif == 'kuis') : ?>
            <div class="box">
                <h5 class="fw-bold mb-3" style="color: #1cb0f6;">
                    <?php echo $edit_kuis ? 'Edit Soal Kuis' : 'Tambah Soal Kuis Baru'; ?>
                </h5>
                <form method="POST">
                    <input type="hidden" name="id_kuis" value="<?php echo $edit_kuis['id'] ?? ''; ?>">
                    <div class="row g-2 mb-2">
                        <div class="col-md-7">
                            <label class="form-label">Pilih Materi Tujuan</label>
                            <select name="materi_id" class="form-select" required>
                                <?php foreach ($daftar_materi as $opt) : ?>
                                    <option value="<?php echo $opt['id']; ?>" <?php echo (($edit_kuis['materi_id'] ?? '') == $opt['id']) ? 'selected' : ''; ?>>
                                        [<?php echo $opt['bahasa']; ?> - <?php echo ucfirst($opt['kelas']); ?>] <?php echo htmlspecialchars($opt['judul']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-5">
                            <label class="form-label">Tipe Soal</label>
                            <select name="tipe_soal" id="pilihTipeSoal" class="form-select" onchange="aturFormSoal()" required>
                                <option value="pilgan" <?php echo (($edit_kuis['tipe_soal'] ?? '') == 'pilgan') ? 'selected' : ''; ?>>Pilihan Ganda</option>
                                <option value="susun_kata" <?php echo (($edit_kuis['tipe_soal'] ?? '') == 'susun_kata') ? 'selected' : ''; ?>>Susun Kata (Klik Kotak)</option>
                                <option value="ketik" <?php echo (($edit_kuis['tipe_soal'] ?? '') == 'ketik') ? 'selected' : ''; ?>>Ketik Manual / Isian</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-2">
                        <label class="form-label">Pertanyaan</label>
                        <input type="text" name="pertanyaan" class="form-control" value="<?php echo htmlspecialchars($edit_kuis['pertanyaan'] ?? ''); ?>" required>
                    </div>

                    <div id="areaPilgan" class="row g-2 mb-2">
                        <div class="col-md-6">
                            <label class="form-label">Pilihan A</label>
                            <input type="text" name="opsi_a" class="form-control" value="<?php echo htmlspecialchars($edit_kuis['opsi_a'] ?? ''); ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Pilihan B</label>
                            <input type="text" name="opsi_b" class="form-control" value="<?php echo htmlspecialchars($edit_kuis['opsi_b'] ?? ''); ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Pilihan C</label>
                            <input type="text" name="opsi_c" class="form-control" value="<?php echo htmlspecialchars($edit_kuis['opsi_c'] ?? ''); ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Pilihan D</label>
                            <input type="text" name="opsi_d" class="form-control" value="<?php echo htmlspecialchars($edit_kuis['opsi_d'] ?? ''); ?>">
                        </div>
                    </div>

                    <div id="areaSusunKata" class="mb-2" style="display: none;">
                        <label class="form-label">Kata Acak (Pisahkan tiap kata dengan tanda | )</label>
                        <input type="text" name="kata_acak" class="form-control" value="<?php echo htmlspecialchars($edit_kuis['kata_acak'] ?? ''); ?>" placeholder="Contoh: morning|Good|everyone">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Kunci Jawaban Benar</label>
                        <input type="text" name="jawaban_benar" class="form-control" value="<?php echo htmlspecialchars($edit_kuis['jawaban_benar'] ?? ''); ?>" required>
                    </div>

                    <button type="submit" name="simpan_kuis" class="btn">
                        <?php echo $edit_kuis ? 'Update Soal' : 'Simpan Soal'; ?>
                    </button>
                    <?php if ($edit_kuis) : ?>
                        <a href="admin_dashboard.php?tab=kuis" class="btn btn-secondary ms-2">Batal Edit</a>
                    <?php endif; ?>
                </form>

                <hr class="my-4">
                <h6 class="fw-bold">Daftar Soal Kuis Tersimpan</h6>
                <div class="table-responsive">
                    <table class="table table-bordered align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Materi</th>
                                <th>Tipe</th>
                                <th>Pertanyaan</th>
                                <th>Kunci Jawaban</th>
                                <th style="width: 140px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($daftar_kuis as $k) : ?>
                                <tr>
                                    <td><?php echo $k['bahasa']; ?> (<?php echo ucfirst($k['kelas']); ?>)<br><small class="text-muted"><?php echo htmlspecialchars($k['judul_materi']); ?></small></td>
                                    <td><?php echo $k['tipe_soal']; ?></td>
                                    <td><?php echo htmlspecialchars($k['pertanyaan']); ?></td>
                                    <td><b><?php echo htmlspecialchars($k['jawaban_benar']); ?></b></td>
                                    <td>
                                        <a href="admin_dashboard.php?tab=kuis&edit_kuis=<?php echo $k['id']; ?>" class="btn btn-warning py-1 px-2 text-dark" style="font-size: 12px; border-bottom-color: #d39e00;">Edit</a>
                                        <a href="admin_dashboard.php?hapus_kuis=<?php echo $k['id']; ?>" class="btn btn-danger py-1 px-2" style="font-size: 12px;" onclick="return confirm('Hapus soal ini?')">Hapus</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        <?php else : ?>
            <div class="box">
                <h5 class="fw-bold mb-3" style="color: #1cb0f6;">Daftar Pengguna Terdaftar</h5>
                <div class="table-responsive">
                    <table class="table table-bordered align-middle mb-0">
                        <thead>
                            <tr>
                                <th style="width: 60px;">ID</th>
                                <th>Nama Lengkap</th>
                                <th>Username</th>
                                <th style="width: 100px;">Role</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($daftar_users as $u) : ?>
                                <tr>
                                    <td><?php echo $u['id']; ?></td>
                                    <td><?php echo htmlspecialchars($u['nama']); ?></td>
                                    <td><?php echo htmlspecialchars($u['username']); ?></td>
                                    <td><span class="badge bg-info text-dark"><?php echo strtoupper($u['role']); ?></span></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>

    </div>

    <script>
        function aturFormSoal() {
            const tipe = document.getElementById('pilihTipeSoal');
            if (!tipe) return;
            const areaPilgan = document.getElementById('areaPilgan');
            const areaSusun  = document.getElementById('areaSusunKata');

            if (tipe.value === 'pilgan') {
                areaPilgan.style.display = 'flex';
                areaSusun.style.display  = 'none';
            } else if (tipe.value === 'susun_kata') {
                areaPilgan.style.display = 'none';
                areaSusun.style.display  = 'block';
            } else {
                areaPilgan.style.display = 'none';
                areaSusun.style.display  = 'none';
            }
        }
        window.onload = aturFormSoal;
    </script>

</body>
</html>