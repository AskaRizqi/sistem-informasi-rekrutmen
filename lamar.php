<?php
// HALAMAN PELAMAR (publik): tidak memakai auth.php, bisa dibuka tanpa login.
session_start();
require_once __DIR__ . '/config/koneksi.php';
require_once __DIR__ . '/config/lamaran_helper.php';

// Pesan dari proses_lamar.php (sekali tampil)
$sukses = $_SESSION['lamar_sukses'] ?? null;
$error  = $_SESSION['lamar_error'] ?? '';
$old    = $_SESSION['lamar_old'] ?? [];
unset($_SESSION['lamar_sukses'], $_SESSION['lamar_error'], $_SESSION['lamar_old']);

// Hanya lowongan yang statusnya Buka dan masih dalam periode pendaftaran
$daftar = [];
$q = mysqli_query($koneksi,
    "SELECT l.id_lowongan, l.judul_lowongan, l.jumlah_dibutuhkan, l.tanggal_tutup, l.deskripsi,
            j.nama_jabatan, d.nama_departemen
     FROM lowongan l
     JOIN jabatan j ON l.id_jabatan = j.id_jabatan
     JOIN departemen d ON j.id_departemen = d.id_departemen
     WHERE l.status = 'Buka' AND CURDATE() BETWEEN l.tanggal_buka AND l.tanggal_tutup
       AND j.status = 'Aktif' AND d.status = 'Aktif'
     ORDER BY l.tanggal_tutup, l.judul_lowongan");
while ($r = mysqli_fetch_assoc($q)) {
    $daftar[] = $r;
}

$pilih = (int) ($old['id_lowongan'] ?? ($_GET['lowongan'] ?? 0));
$anggota = require __DIR__ . '/config/anggota.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lowongan Kerja - <?= e(APP_NAME) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="<?= url('assets/css/style.css') ?>" rel="stylesheet">
</head>
<body>
<header class="app-header">
    <span class="app-brand">
        <i class="bi bi-people-fill"></i>
        <span>
            <strong>Lowongan Kerja</strong>
            <small><?= e(APP_NAME) ?></small>
        </span>
    </span>
</header>

<main class="container py-4" style="max-width: 1100px;">
    <div class="mb-4">
        <h1 class="fs-3 fw-bold mb-1">Lowongan yang sedang dibuka</h1>
        <p class="text-muted mb-0">Pilih posisi yang sesuai, lalu isi formulir lamaran di samping. Tim HR akan menghubungi Anda melalui email atau nomor HP.</p>
    </div>

    <?php if ($sukses): ?>
        <div class="alert alert-success">
            <strong>Lamaran terkirim.</strong>
            Terima kasih, <?= e($sukses['nama']) ?>. Anda melamar posisi <strong><?= e($sukses['posisi']) ?></strong>
            (<?= e($sukses['departemen']) ?>). Kode pelamar Anda: <strong><?= e($sukses['kode']) ?></strong>.
            Simpan kode ini untuk keperluan komunikasi dengan tim HR.
        </div>
    <?php endif; ?>

    <?php if ($error !== ''): ?>
        <div class="alert alert-danger"><?= e($error) ?></div>
    <?php endif; ?>

    <?php if (!$daftar): ?>
        <div class="panel text-center text-muted py-5">Saat ini belum ada lowongan yang dibuka. Silakan kunjungi halaman ini lagi nanti.</div>
    <?php else: ?>
    <div class="row g-4">
        <div class="col-lg-7">
            <?php foreach ($daftar as $l): ?>
                <div class="panel mb-3" <?= (int) $l['id_lowongan'] === $pilih ? 'style="border: 2px solid var(--teal);"' : '' ?>>
                    <div class="d-flex justify-content-between gap-3 flex-wrap">
                        <div>
                            <h2 class="fs-5 fw-bold mb-1"><?= e($l['judul_lowongan']) ?></h2>
                            <div class="text-muted small">Departemen <?= e($l['nama_departemen']) ?>, jabatan <?= e($l['nama_jabatan']) ?></div>
                        </div>
                        <a href="lamar.php?lowongan=<?= (int) $l['id_lowongan'] ?>#form"
                           class="btn btn-sm btn-outline-primary align-self-start">Lamar posisi ini</a>
                    </div>
                    <?php if (trim((string) $l['deskripsi']) !== ''): ?>
                        <p class="mt-2 mb-2"><?= e($l['deskripsi']) ?></p>
                    <?php endif; ?>
                    <div class="d-flex flex-wrap gap-3 small text-muted mt-2">
                        <span><i class="bi bi-person-plus"></i> Dibutuhkan <?= (int) $l['jumlah_dibutuhkan'] ?> orang</span>
                        <span><i class="bi bi-calendar-event"></i> Ditutup <?= tgl($l['tanggal_tutup']) ?></span>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="col-lg-5">
            <div class="panel sticky-lg-top" id="form" style="top: 5rem;">
                <div class="panel-title">Formulir Lamaran</div>
                <form method="post" action="proses_lamar.php" class="row g-3">
                    <!-- Kolom jebakan untuk bot: manusia tidak melihat dan tidak mengisinya -->
                    <div style="position:absolute; left:-9999px;" aria-hidden="true">
                        <input type="text" name="website" tabindex="-1" autocomplete="off">
                    </div>

                    <div class="col-12">
                        <label for="id_lowongan" class="form-label">Posisi yang Dilamar</label>
                        <select class="form-select" id="id_lowongan" name="id_lowongan" required>
                            <option value="">-- Pilih posisi --</option>
                            <?php foreach ($daftar as $l): ?>
                                <option value="<?= (int) $l['id_lowongan'] ?>" <?= (int) $l['id_lowongan'] === $pilih ? 'selected' : '' ?>>
                                    <?= e($l['judul_lowongan']) ?> (<?= e($l['nama_departemen']) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-12">
                        <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
                        <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap"
                               value="<?= e($old['nama_lengkap'] ?? '') ?>" maxlength="150" required>
                    </div>
                    <div class="col-12">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email"
                               value="<?= e($old['email'] ?? '') ?>" maxlength="100" required>
                    </div>
                    <div class="col-12">
                        <label for="no_hp" class="form-label">No. HP</label>
                        <input type="text" class="form-control" id="no_hp" name="no_hp"
                               value="<?= e($old['no_hp'] ?? '') ?>" maxlength="20" required>
                    </div>
                    <div class="col-12">
                        <label for="pendidikan_terakhir" class="form-label">Pendidikan Terakhir</label>
                        <select class="form-select" id="pendidikan_terakhir" name="pendidikan_terakhir" required>
                            <?php foreach (PENDIDIKAN as $opsi): ?>
                                <option value="<?= e($opsi) ?>" <?= ($old['pendidikan_terakhir'] ?? 'S1') === $opsi ? 'selected' : '' ?>><?= e($opsi) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-12">
                        <label for="alamat" class="form-label">Alamat</label>
                        <textarea class="form-control" id="alamat" name="alamat" rows="2" maxlength="500"><?= e($old['alamat'] ?? '') ?></textarea>
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary w-100">Kirim Lamaran</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?php endif; ?>
</main>

<footer class="app-footer">
    <div class="footer-inner">
        <div class="footer-info">
            <strong>&copy; 2026 <?= e(APP_NAME) ?></strong>
            <span><?= e(MATA_KULIAH) ?></span>
            <span><?= e(PRODI) ?></span>
        </div>
        <div class="footer-team">
            <div class="footer-team-title">Tim Pengembang &mdash; <?= e(NAMA_KELOMPOK) ?></div>
            <ul class="team-list">
                <?php foreach ($anggota as $a): ?>
                    <li>
                        <span class="team-nama"><?= e($a['nama']) ?></span>
                        <span class="team-nim"><?= e($a['nim']) ?></span>
                        <span class="team-peran"><?= e($a['peran']) ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</footer>
</body>
</html>
