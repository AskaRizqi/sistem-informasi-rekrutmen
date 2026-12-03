# Recruitment Information System (SI Rekrutmen Karyawan)

A web-based recruitment information system for managing job vacancies, applicants, and selection stages, with a dashboard and recruitment reports. Built as a course project for *Management Application Computing* (Komputer Aplikasi Manajemen V), Management Study Program, Universitas Komputer Indonesia (UNIKOM).


## Features

- **Secure login**: passwords stored as hashes (`password_hash` / `password_verify`), session-based access control, and protected pages that redirect to login.
- **Dashboard**: summary cards (open vacancies, applications in process, total applications, active applicants, positions, and departments) and a breakdown of applications per selection stage.
- **Master data management (CRUD + search)** for:
  - Departments
  - Positions (linked to departments)
  - Selection stages
  - Applicants
  - Vacancies (linked to positions)
- **Application tracking**: applications link a vacancy, an applicant, and the current selection stage.
- **Reports**: applications per vacancy and selection stage recap.
- **Data integrity**: foreign keys prevent deleting data that is still in use, and the app shows a clear message instead of failing.

## Tech Stack

| Layer | Technology |
|---|---|
| Backend | PHP (native) with `mysqli` and prepared statements |
| Database | MySQL (managed with phpMyAdmin) |
| Frontend | HTML, CSS, Bootstrap 5 (loaded via CDN) |
| Local server | XAMPP |

## Database Design

Database `db_rekrutmen` has **7 tables** with primary and foreign keys:

| Table | Type | Relationships |
|---|---|---|
| `departemen` | Master | - |
| `jabatan` | Master | `id_departemen` → `departemen` |
| `tahapan_seleksi` | Master | - |
| `pelamar` | Master | - |
| `lowongan` | Master | `id_jabatan` → `jabatan` |
| `lamaran` | Transaction | → `lowongan`, `pelamar`, `tahapan_seleksi` |
| `users` | Authentication | - |

All sample data in `database/db_rekrutmen.sql` is **dummy data** (fictional names, `@gmail.com` emails).

## Getting Started (XAMPP)

1. Download or clone this repository, then **rename the folder to `rekrutmen`** and copy it into `C:\xampp\htdocs\`.
2. Start **Apache** and **MySQL** in the XAMPP Control Panel.
3. Open phpMyAdmin → **Import** tab → select `database/db_rekrutmen.sql` → **Go**.
4. Open `http://localhost/rekrutmen/buat_admin.php` **once** to create the admin account, then **delete `buat_admin.php`**.
5. Open `http://localhost/rekrutmen/` and log in.

**Demo account**

| Username | Password |
|---|---|
| `admin` | `admin123` |

Notes:
- If the folder has a different name, update `BASE_URL` in `config/app.php`.
- If MySQL uses a password, update it in `config/koneksi.php` (the default XAMPP setup uses user `root` with an empty password).
- An internet connection is needed because Bootstrap is loaded from a CDN.

## Project Structure

```
rekrutmen/
├── dashboard.php, login.php, proses_login.php, logout.php, buat_admin.php
├── config/        app.php, koneksi.php, helpers.php, auth.php, anggota.php
├── layout/        header.php, sidebar.php, footer.php
├── departemen/ jabatan/ lowongan/ pelamar/ tahapan/
│     index.php (list + search), tambah.php, proses_tambah.php,
│     edit.php, proses_edit.php, hapus.php, _form.php
├── transaksi/lamaran/index.php
├── laporan/       lamaran_per_lowongan.php, rekap_tahapan.php
├── assets/css/style.css
└── database/db_rekrutmen.sql
```

## How the CRUD Flow Works

- **List + search**: `index.php` (GET `keyword` with `LIKE`)
- **Create**: `tambah.php` → `proses_tambah.php` (`INSERT`)
- **Update**: `edit.php?id=` loads existing data → `proses_edit.php` (`UPDATE ... WHERE`)
- **Delete**: confirmation button → `hapus.php` (`DELETE`); blocked by foreign keys if the record is still referenced
- **Relation dropdowns**: positions choose a department, vacancies choose a position (see each `_form.php`)

## Limitations

This is a learning project, not production software. Known gaps include no role-based permissions beyond login, no CSRF protection, no file upload for CVs, and a hardcoded demo admin account. It is meant to demonstrate relational database design and basic CRUD, authentication, and reporting in PHP and MySQL.

## Authors

- Muhammad Rizqi Ramadhani
- _teammate name_

## License

Created for academic purposes. Feel free to use it as a learning reference.
