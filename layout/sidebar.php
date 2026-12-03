<?php
// SIDEBAR: 4 menu utama (Dashboard, Master Data, Transaksi, Laporan).
// Tidak ada query database di sini. Menu aktif ditentukan oleh variabel $menu_aktif.
$menu_aktif = $menu_aktif ?? '';

$grup = [
    'Master Data' => ['icon' => 'bi-database', 'items' => [
        'departemen' => ['Departemen', 'departemen/index.php'],
        'jabatan'    => ['Jabatan', 'jabatan/index.php'],
        'lowongan'   => ['Lowongan', 'lowongan/index.php'],
        'tahapan'    => ['Tahapan Seleksi', 'tahapan/index.php'],
    ]],
    'Transaksi' => ['icon' => 'bi-arrow-left-right', 'items' => [
        'lamaran'    => ['Lamaran Masuk', 'transaksi/lamaran/index.php'],
    ]],
    'Laporan' => ['icon' => 'bi-file-earmark-bar-graph', 'items' => [
        'lap_lowongan' => ['Lamaran per Lowongan', 'laporan/lamaran_per_lowongan.php'],
        'lap_tahapan'  => ['Rekap Tahapan Seleksi', 'laporan/rekap_tahapan.php'],
    ]],
];
?>
<div class="app-body">
<nav id="sidebar" class="sidebar collapse d-lg-block" aria-label="Menu utama">
    <a class="side-link <?= $menu_aktif === 'dashboard' ? 'active' : '' ?>" href="<?= url('dashboard.php') ?>">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>

    <?php foreach ($grup as $nama => $g):
        $idg = 'grup-' . strtolower(str_replace(' ', '-', $nama));
        $terbuka = array_key_exists($menu_aktif, $g['items']);
    ?>
        <button class="side-group" type="button" data-bs-toggle="collapse"
                data-bs-target="#<?= $idg ?>" aria-expanded="<?= $terbuka ? 'true' : 'false' ?>">
            <i class="bi <?= $g['icon'] ?>"></i> <?= e($nama) ?>
            <i class="bi bi-chevron-down ms-auto chevron"></i>
        </button>
        <div class="collapse <?= $terbuka ? 'show' : '' ?>" id="<?= $idg ?>">
            <?php foreach ($g['items'] as $kunci => $m): ?>
                <a class="side-sub <?= $menu_aktif === $kunci ? 'active' : '' ?>" href="<?= url($m[1]) ?>">
                    <?= e($m[0]) ?>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endforeach; ?>

    <hr class="my-3">
    <a class="side-link" href="<?= url('lamar.php') ?>" target="_blank" rel="noopener">
        <i class="bi bi-box-arrow-up-right"></i> Halaman Pelamar
    </a>
</nav>
