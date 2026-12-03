<?php
// Proses formulir lamaran dari halaman pelamar (publik, tanpa login).
session_start();
require_once __DIR__ . '/config/koneksi.php';
require_once __DIR__ . '/config/lamaran_helper.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('lamar.php');
}

// Kolom jebakan terisi = kemungkinan bot, abaikan
if (!empty($_POST['website'])) {
    redirect('lamar.php');
}

$p = ambil_input_pelamar($_POST);
$id_lowongan = (int) ($_POST['id_lowongan'] ?? 0);

$error = validasi_pelamar($p);

// Pastikan lowongan memang masih dibuka (jangan percaya input dari form)
$low = null;
if ($id_lowongan <= 0) {
    $error[] = 'Pilih posisi yang dilamar.';
} else {
    $stmt = mysqli_prepare($koneksi,
        "SELECT l.judul_lowongan, d.nama_departemen
         FROM lowongan l
         JOIN jabatan j ON l.id_jabatan = j.id_jabatan
         JOIN departemen d ON j.id_departemen = d.id_departemen
         WHERE l.id_lowongan = ? AND l.status = 'Buka'
           AND CURDATE() BETWEEN l.tanggal_buka AND l.tanggal_tutup");
    mysqli_stmt_bind_param($stmt, 'i', $id_lowongan);
    mysqli_stmt_execute($stmt);
    $low = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    if (!$low) {
        $error[] = 'Lowongan tidak tersedia atau sudah ditutup.';
    }
}

// Lamaran baru selalu mulai dari tahapan pertama
$id_tahapan = tahapan_awal($koneksi);
if ($id_tahapan <= 0) {
    $error[] = 'Proses seleksi belum disiapkan. Silakan coba lagi nanti.';
}

if ($error) {
    $_SESSION['lamar_old'] = $_POST;
    $_SESSION['lamar_error'] = implode(' ', $error);
    redirect('lamar.php?lowongan=' . $id_lowongan . '#form');
}

try {
    $hasil = simpan_lamaran($koneksi, $p, $id_lowongan, $id_tahapan, 'Proses', date('Y-m-d'));
    $_SESSION['lamar_sukses'] = [
        'kode'       => $hasil['kode'],
        'nama'       => $p['nama_lengkap'],
        'posisi'     => $low['judul_lowongan'],
        'departemen' => $low['nama_departemen'],
    ];
    redirect('lamar.php');
} catch (mysqli_sql_exception $e) {
    $_SESSION['lamar_old'] = $_POST;
    // Pesan teknis tidak ditampilkan ke pelamar
    $_SESSION['lamar_error'] = ((int) $e->getCode() === 1062)
        ? 'Anda sudah pernah melamar ke posisi ini.'
        : 'Lamaran gagal dikirim. Silakan coba lagi.';
    redirect('lamar.php?lowongan=' . $id_lowongan . '#form');
}
