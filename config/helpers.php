<?php
// Fungsi bantu yang dipakai di seluruh halaman.

// Mencegah XSS: selalu bungkus data dari database / input dengan e()
function e($teks)
{
    return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
}

// Membuat alamat lengkap dari BASE_URL
function url($path = '')
{
    return BASE_URL . '/' . ltrim($path, '/');
}

function redirect($path)
{
    header('Location: ' . url($path));
    exit;
}

// Pesan sekali tampil (flash message) setelah tambah / edit / hapus
function set_flash($tipe, $pesan)
{
    $_SESSION['flash'] = ['tipe' => $tipe, 'pesan' => $pesan];
}

function tampil_flash()
{
    if (empty($_SESSION['flash'])) {
        return;
    }
    $f = $_SESSION['flash'];
    unset($_SESSION['flash']);
    echo '<div class="alert alert-' . e($f['tipe']) . ' alert-dismissible fade show" role="alert">'
        . e($f['pesan'])
        . '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button></div>';
}

// Label status berwarna
function badge_status($status)
{
    $warna = [
        'Aktif'    => 'success',
        'Buka'     => 'success',
        'Diterima' => 'success',
        'Proses'   => 'warning',
        'Selesai'  => 'info',
        'Nonaktif' => 'secondary',
        'Tutup'    => 'secondary',
        'Ditolak'  => 'danger',
    ];
    $kelas = $warna[$status] ?? 'secondary';
    return '<span class="badge text-bg-' . $kelas . '">' . e($status) . '</span>';
}

// Format tanggal: 2026-12-03 -> 03/12/2026
function tgl($tanggal)
{
    return $tanggal ? date('d/m/Y', strtotime($tanggal)) : '-';
}
