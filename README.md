# SI Rekrutmen Karyawan

Tugas kelompok UTS - Komputer Aplikasi Manajemen V.
Teknologi: PHP Native, MySQL (mysqli + prepared statement), Bootstrap 5.

## Cara menjalankan (XAMPP)

1. Salin folder `rekrutmen` ke `C:\xampp\htdocs\`.
2. Nyalakan **Apache** dan **MySQL** di XAMPP Control Panel.
3. Buka phpMyAdmin, tab **Import**, pilih `database/db_rekrutmen.sql`, klik **Go**.
4. Buka `http://localhost/rekrutmen/buat_admin.php` **sekali saja** untuk membuat akun admin, lalu **hapus file `buat_admin.php`**.
5. Buka `http://localhost/rekrutmen/` dan masuk dengan `admin` / `admin123`.

Catatan:
- Kalau folder diberi nama lain, ubah `BASE_URL` di `config/app.php`.
- Kalau MySQL memakai password, ubah di `config/koneksi.php`.
- Perlu internet saat menjalankan karena Bootstrap dimuat dari CDN.

## Yang perlu diisi kelompok

- `config/anggota.php`: nama, NIM, dan peran anggota (tampil di footer).
- `config/app.php`: `NAMA_KELOMPOK`.

## Struktur database (db_rekrutmen)

| Tabel | Jenis | Relasi |
|---|---|---|
| departemen | master | - |
| jabatan | master | jabatan.id_departemen -> departemen |
| tahapan_seleksi | master | - |
| pelamar | master | - |
| lowongan | master | lowongan.id_jabatan -> jabatan |
| lamaran | transaksi | -> lowongan, pelamar, tahapan_seleksi |
| users | login | - |

## Struktur folder

```
rekrutmen/
├── dashboard.php, login.php, proses_login.php, logout.php, buat_admin.php
├── config/      app.php, koneksi.php, helpers.php, auth.php, anggota.php
├── layout/      header.php, sidebar.php, footer.php
├── departemen/ jabatan/ lowongan/ pelamar/ tahapan/
│     index.php (tampil + cari), tambah.php, proses_tambah.php,
│     edit.php, proses_edit.php, hapus.php, _form.php
├── transaksi/lamaran/index.php
├── laporan/     lamaran_per_lowongan.php, rekap_tahapan.php
├── assets/css/style.css
└── database/db_rekrutmen.sql
```

## Alur CRUD (sama untuk semua master)

- **Tampil + Cari**: `index.php` (GET `keyword` + `LIKE`)
- **Tambah**: `tambah.php` -> `proses_tambah.php` (INSERT)
- **Edit**: `edit.php?id=` (SELECT data lama) -> `proses_edit.php` (UPDATE ... WHERE)
- **Hapus**: tombol Hapus (konfirmasi) -> `hapus.php` (DELETE). Jika data masih dipakai tabel lain, MySQL menolak (foreign key) dan aplikasi menampilkan pesan.
- **Dropdown relasi**: `jabatan` memilih `departemen`, `lowongan` memilih `jabatan` (lihat `_form.php`).

## Checklist demo UTS

- [ ] Database dan tabel terbuka tanpa error; PK, FK, relationship dapat dijelaskan
- [ ] Login berhasil; akses `dashboard.php` tanpa login ditolak
- [ ] Dashboard tampil dengan header, sidebar, footer, dan informasi ringkas
- [ ] Sidebar mengarah ke modul yang benar
- [ ] Tiap master: tampil, tambah, edit, hapus, cari
- [ ] Coba hapus departemen yang sudah dipakai jabatan (pesan penolakan FK)
- [ ] Setiap anggota paham bagian yang dikerjakan
