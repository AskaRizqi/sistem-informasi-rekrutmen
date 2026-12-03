<?php
// Form bersama untuk tambah.php dan edit.php.
// Variabel dari halaman pemanggil: $data (nilai isian), $action (tujuan form)
$opsi_id_jabatan = mysqli_query($koneksi,
    "SELECT id_jabatan AS nilai, nama_jabatan AS teks FROM jabatan WHERE status = 'Aktif' OR id_jabatan = " . (int) ($data['id_jabatan'] ?? 0) . " ORDER BY nama_jabatan");
?>
<form method="post" action="<?= e($action) ?>" class="row g-3">
    <?php if (!empty($data['id_lowongan'])): ?>
        <input type="hidden" name="id_lowongan" value="<?= (int) $data['id_lowongan'] ?>">
    <?php endif; ?>
    <div class="col-md-6">
        <label for="kode_lowongan" class="form-label">Kode Lowongan</label>
        <input type="text" class="form-control" id="kode_lowongan" name="kode_lowongan" value="<?= e($data['kode_lowongan'] ?? '') ?>" maxlength="20" placeholder="Contoh: LWG006" required>
    </div>
    <div class="col-md-6">
        <label for="judul_lowongan" class="form-label">Judul Lowongan</label>
        <input type="text" class="form-control" id="judul_lowongan" name="judul_lowongan" value="<?= e($data['judul_lowongan'] ?? '') ?>" maxlength="150" required>
    </div>
    <div class="col-md-6">
        <label for="id_jabatan" class="form-label">Jabatan</label>
        <select class="form-select" id="id_jabatan" name="id_jabatan" required>
            <option value="">-- Pilih Jabatan --</option>
            <?php while ($o = mysqli_fetch_assoc($opsi_id_jabatan)): ?>
                <option value="<?= (int) $o['nilai'] ?>" <?= (int) ($data['id_jabatan'] ?? 0) === (int) $o['nilai'] ? 'selected' : '' ?>><?= e($o['teks']) ?></option>
            <?php endwhile; ?>
        </select>
    </div>
    <div class="col-md-6">
        <label for="jumlah_dibutuhkan" class="form-label">Jumlah Dibutuhkan</label>
        <input type="number" class="form-control" id="jumlah_dibutuhkan" name="jumlah_dibutuhkan" value="<?= e($data['jumlah_dibutuhkan'] ?? '1') ?>" min="1" required>
    </div>
    <div class="col-md-6">
        <label for="tanggal_buka" class="form-label">Tanggal Buka</label>
        <input type="date" class="form-control" id="tanggal_buka" name="tanggal_buka" value="<?= e($data['tanggal_buka'] ?? '') ?>" required>
    </div>
    <div class="col-md-6">
        <label for="tanggal_tutup" class="form-label">Tanggal Tutup</label>
        <input type="date" class="form-control" id="tanggal_tutup" name="tanggal_tutup" value="<?= e($data['tanggal_tutup'] ?? '') ?>" required>
    </div>
    <div class="col-md-6">
        <label for="status" class="form-label">Status</label>
        <select class="form-select" id="status" name="status" required>
            <?php foreach (['Buka', 'Tutup'] as $opsi): ?>
                <option value="<?= e($opsi) ?>" <?= ($data['status'] ?? 'Buka') === $opsi ? 'selected' : '' ?>><?= e($opsi) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-12">
        <label for="deskripsi" class="form-label">Deskripsi Singkat</label>
        <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3"><?= e($data['deskripsi'] ?? '') ?></textarea>
    </div>
    <div class="col-12 d-flex gap-2">
        <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Simpan</button>
        <a href="index.php" class="btn btn-outline-secondary">Batal</a>
    </div>
</form>
