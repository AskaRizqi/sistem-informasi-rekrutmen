<?php
require_once __DIR__ . '/../config/auth.php';
$judul = 'Tambah Lowongan';
$menu_aktif = 'lowongan';

// Nilai awal form; jika sebelumnya ada error validasi, isian lama dikembalikan
$data = ['jumlah_dibutuhkan' => '1', 'status' => 'Buka'];
if (isset($_SESSION['old'])) {
    $data = array_merge($data, $_SESSION['old']);
    unset($_SESSION['old']);
}
$action = 'proses_tambah.php';

require_once __DIR__ . '/../layout/header.php';
require_once __DIR__ . '/../layout/sidebar.php';
?>
<main class="content p-4">
    <div class="page-head">
        <h1>Tambah Lowongan</h1>
    </div>

    <?php tampil_flash(); ?>

    <div class="panel">
        <?php require __DIR__ . '/_form.php'; ?>
    </div>
</main>
<?php require_once __DIR__ . '/../layout/footer.php'; ?>
