<?php
require_once __DIR__ . '/config/auth.php';
$judul = 'Dashboard';
$menu_aktif = 'dashboard';

// Menghitung jumlah baris dari sebuah query COUNT(*) AS total
function hitung($koneksi, $sql)
{
    $q = mysqli_query($koneksi, $sql);
    $row = mysqli_fetch_assoc($q);
    return (int) $row['total'];
}

$kartu = [
    ['Lowongan Dibuka',     hitung($koneksi, "SELECT COUNT(*) AS total FROM lowongan WHERE status = 'Buka'"),          'utama'],
    ['Lamaran Dalam Proses', hitung($koneksi, "SELECT COUNT(*) AS total FROM lamaran WHERE status_lamaran = 'Proses'"), 'sorot'],
    ['Total Lamaran',       hitung($koneksi, "SELECT COUNT(*) AS total FROM lamaran"),                                  ''],
    ['Pelamar Aktif',       hitung($koneksi, "SELECT COUNT(*) AS total FROM pelamar WHERE status = 'Aktif'"),          ''],
    ['Jabatan Aktif',       hitung($koneksi, "SELECT COUNT(*) AS total FROM jabatan WHERE status = 'Aktif'"),          ''],
    ['Departemen Aktif',    hitung($koneksi, "SELECT COUNT(*) AS total FROM departemen WHERE status = 'Aktif'"),       ''],
];

// Pelamar yang sedang diproses di setiap tahapan seleksi
$pipeline = [];
$q = mysqli_query($koneksi,
    "SELECT t.nama_tahapan, COUNT(a.id_lamaran) AS jumlah
     FROM tahapan_seleksi t
     LEFT JOIN lamaran a ON a.id_tahapan = t.id_tahapan AND a.status_lamaran = 'Proses'
     WHERE t.status = 'Aktif'
     GROUP BY t.id_tahapan, t.nama_tahapan, t.urutan
     ORDER BY t.urutan");
while ($r = mysqli_fetch_assoc($q)) {
    $pipeline[] = $r;
}
$maks = 1;
foreach ($pipeline as $p) {
    $maks = max($maks, (int) $p['jumlah']);
}

// Lowongan yang masih dibuka beserta jumlah pelamarnya
$lowongan = mysqli_query($koneksi,
    "SELECT l.kode_lowongan, l.judul_lowongan, d.nama_departemen, l.jumlah_dibutuhkan,
            l.tanggal_tutup, COUNT(a.id_lamaran) AS jumlah_pelamar
     FROM lowongan l
     JOIN jabatan j ON l.id_jabatan = j.id_jabatan
     JOIN departemen d ON j.id_departemen = d.id_departemen
     LEFT JOIN lamaran a ON a.id_lowongan = l.id_lowongan
     WHERE l.status = 'Buka'
     GROUP BY l.id_lowongan, l.kode_lowongan, l.judul_lowongan, d.nama_departemen,
              l.jumlah_dibutuhkan, l.tanggal_tutup
     ORDER BY l.tanggal_tutup
     LIMIT 5");

// Lamaran terbaru
$terbaru = mysqli_query($koneksi,
    "SELECT p.nama_lengkap, l.judul_lowongan, t.nama_tahapan, a.status_lamaran, a.tanggal_lamaran
     FROM lamaran a
     JOIN pelamar p ON a.id_pelamar = p.id_pelamar
     JOIN lowongan l ON a.id_lowongan = l.id_lowongan
     JOIN tahapan_seleksi t ON a.id_tahapan = t.id_tahapan
     ORDER BY a.tanggal_lamaran DESC, a.id_lamaran DESC
     LIMIT 6");

require_once __DIR__ . '/layout/header.php';
require_once __DIR__ . '/layout/sidebar.php';
?>
<main class="content p-4">
    <div class="page-head">
        <div>
            <h1>Dashboard</h1>
            <p class="text-muted mb-0">Ringkasan proses rekrutmen saat ini.</p>
        </div>
    </div>

    <?php tampil_flash(); ?>

    <div class="stat-grid">
        <?php foreach ($kartu as $k): ?>
            <div class="stat <?= e($k[2]) ?>">
                <div class="angka"><?= $k[1] ?></div>
                <div class="label"><?= e($k[0]) ?></div>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="row g-3">
        <div class="col-xl-5">
            <div class="panel h-100">
                <div class="panel-title">Pelamar di Setiap Tahapan Seleksi</div>
                <?php foreach ($pipeline as $p): ?>
                    <div class="pipeline-row">
                        <div class="nama"><?= e($p['nama_tahapan']) ?></div>
                        <div class="pipeline-bar"><span style="width: <?= round(((int) $p['jumlah'] / $maks) * 100) ?>%"></span></div>
                        <div class="jumlah"><?= (int) $p['jumlah'] ?></div>
                    </div>
                <?php endforeach; ?>
                <?php if (!$pipeline): ?>
                    <p class="text-muted mb-0">Belum ada tahapan seleksi aktif.</p>
                <?php endif; ?>
                <p class="text-muted small mt-3 mb-0">Hanya lamaran dengan status Proses yang dihitung.</p>
            </div>
        </div>

        <div class="col-xl-7">
            <div class="panel h-100">
                <div class="panel-title">Lowongan yang Sedang Dibuka</div>
                <div class="table-responsive">
                    <table class="table table-sm align-middle mb-0">
                        <thead><tr><th>Lowongan</th><th>Departemen</th><th class="text-center">Kuota</th><th class="text-center">Pelamar</th><th>Tutup</th></tr></thead>
                        <tbody>
                        <?php if (mysqli_num_rows($lowongan) === 0): ?>
                            <tr><td colspan="5" class="text-center text-muted py-3">Tidak ada lowongan yang dibuka.</td></tr>
                        <?php endif; ?>
                        <?php while ($r = mysqli_fetch_assoc($lowongan)): ?>
                            <tr>
                                <td><?= e($r['judul_lowongan']) ?></td>
                                <td><?= e($r['nama_departemen']) ?></td>
                                <td class="text-center"><?= (int) $r['jumlah_dibutuhkan'] ?></td>
                                <td class="text-center"><?= (int) $r['jumlah_pelamar'] ?></td>
                                <td><?= tgl($r['tanggal_tutup']) ?></td>
                            </tr>
                        <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="panel">
                <div class="panel-title">Lamaran Terbaru</div>
                <div class="table-responsive">
                    <table class="table table-sm align-middle mb-0">
                        <thead><tr><th>Tanggal</th><th>Pelamar</th><th>Lowongan</th><th>Tahapan</th><th>Status</th></tr></thead>
                        <tbody>
                        <?php if (mysqli_num_rows($terbaru) === 0): ?>
                            <tr><td colspan="5" class="text-center text-muted py-3">Belum ada lamaran.</td></tr>
                        <?php endif; ?>
                        <?php while ($r = mysqli_fetch_assoc($terbaru)): ?>
                            <tr>
                                <td><?= tgl($r['tanggal_lamaran']) ?></td>
                                <td><?= e($r['nama_lengkap']) ?></td>
                                <td><?= e($r['judul_lowongan']) ?></td>
                                <td><?= e($r['nama_tahapan']) ?></td>
                                <td><?= badge_status($r['status_lamaran']) ?></td>
                            </tr>
                        <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</main>
<?php require_once __DIR__ . '/layout/footer.php'; ?>
