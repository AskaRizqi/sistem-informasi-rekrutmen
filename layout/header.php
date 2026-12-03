<?php
// HEADER: membuka halaman HTML + bar atas.
// Variabel yang diisi oleh tiap halaman sebelum memanggil file ini: $judul dan $menu_aktif
require_once __DIR__ . '/../config/auth.php';
$judul = $judul ?? 'Dashboard';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($judul) ?> - <?= e(APP_NAME) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="<?= url('assets/css/style.css') ?>" rel="stylesheet">
</head>
<body>
<header class="app-header">
    <button class="btn btn-sm btn-outline-light d-lg-none me-2" type="button"
            data-bs-toggle="collapse" data-bs-target="#sidebar" aria-label="Buka menu">
        <i class="bi bi-list"></i>
    </button>
    <a class="app-brand" href="<?= url('dashboard.php') ?>">
        <i class="bi bi-people-fill"></i>
        <span>
            <strong><?= e(APP_NAME) ?></strong>
            <small><?= e(APP_SUBTITLE) ?></small>
        </span>
    </a>
    <div class="ms-auto app-user">
        <span class="d-none d-md-inline">
            Selamat datang, <strong><?= e($_SESSION['nama_user'] ?? '') ?></strong>
            <span class="badge text-bg-light ms-1"><?= e($_SESSION['role'] ?? '') ?></span>
        </span>
        <a href="<?= url('logout.php') ?>" class="btn btn-sm btn-outline-light ms-3">
            <i class="bi bi-box-arrow-right"></i> Keluar
        </a>
    </div>
</header>
