<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="card" style="max-width: 640px;">
  <div class="card-header">
    <h3>Informasi Profil</h3>
    <span class="badge badge-primary"><?= esc(strtoupper($user['role'] ?? '')) ?></span>
  </div>
  <div class="card-body">
    <form action="<?= base_url('profile') ?>" method="post">
      <?= csrf_field() ?>
      <div class="form-group" style="margin-bottom: 1rem;">
        <label class="form-label">Username</label>
        <input type="text" class="form-control" value="<?= esc($user['username'] ?? '') ?>" disabled>
      </div>
      <div class="form-group" style="margin-bottom: 1rem;">
        <label class="form-label">Email</label>
        <input type="email" class="form-control" value="<?= esc($user['email'] ?? '') ?>" disabled>
      </div>
      <div class="form-group" style="margin-bottom: 1rem;">
        <label class="form-label" for="nama_lengkap">Nama Lengkap</label>
        <input type="text" id="nama_lengkap" name="nama_lengkap" class="form-control" value="<?= esc(old('nama_lengkap', $user['nama_lengkap'] ?? '')) ?>" required>
      </div>
      <div class="form-group" style="margin-bottom: 1rem;">
        <label class="form-label" for="telepon">Telepon</label>
        <input type="text" id="telepon" name="telepon" class="form-control" value="<?= esc(old('telepon', $user['telepon'] ?? '')) ?>">
      </div>
      <div class="form-group" style="margin-bottom: 1rem;">
        <label class="form-label" for="alamat">Alamat</label>
        <textarea id="alamat" name="alamat" class="form-control" rows="3"><?= esc(old('alamat', $user['alamat'] ?? '')) ?></textarea>
      </div>
      <div class="form-group" style="margin-bottom: 1.25rem;">
        <label class="form-label" for="new_password">Kata Sandi Baru (opsional)</label>
        <input type="password" id="new_password" name="new_password" class="form-control" placeholder="Kosongkan jika tidak ingin mengubah">
      </div>
      <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
    </form>
  </div>
</div>

<?php if (in_array($user['role'] ?? '', ['petani', 'supplier'], true)): ?>
  <?php
    $vStatus = $user['verification_status'] ?? 'unverified';
    $vLabels = [
        'unverified' => ['Belum Verifikasi', 'badge-secondary'],
        'pending'    => ['Menunggu Verifikasi Admin', 'badge-warning'],
        'verified'   => ['Terverifikasi', 'badge-success'],
        'rejected'   => ['Ditolak', 'badge-danger'],
    ];
    [$vText, $vBadge] = $vLabels[$vStatus] ?? ['Belum Verifikasi', 'badge-secondary'];
  ?>
  <div class="card" style="max-width: 640px; margin-top: 1.5rem;">
    <div class="card-header">
      <h3>Verifikasi Akun (KTP)</h3>
      <span class="badge <?= $vBadge ?>"><?= esc($vText) ?></span>
    </div>
    <div class="card-body">
      <p style="font-size: 0.875rem; color: var(--slate-600); margin-bottom: 1rem;">
        Untuk dapat mengupload atau menjual produk di AgriLink, akun Anda harus terverifikasi dengan mengunggah foto KTP.
      </p>

      <?php if ($vStatus === 'rejected' && ! empty($user['verification_notes'])): ?>
        <div class="alert alert-danger" style="margin-bottom: 1rem; padding: 0.75rem; border-radius: var(--radius-md); background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; font-size: 0.85rem;">
          <strong>Alasan Penolakan:</strong> <?= esc($user['verification_notes']) ?>
        </div>
      <?php endif; ?>

      <?php if (! empty($user['ktp_image'])): ?>
        <div style="margin-bottom: 1rem;">
          <div style="font-size: 0.8rem; color: var(--slate-500); margin-bottom: 0.35rem;">Foto KTP Terunggah:</div>
          <img src="<?= base_url($user['ktp_image']) ?>" alt="KTP" style="max-width: 280px; border-radius: var(--radius-md); border: 1px solid var(--slate-200);">
        </div>
      <?php endif; ?>

      <?php if ($vStatus !== 'verified'): ?>
        <form action="<?= base_url('profile/ktp') ?>" method="post" enctype="multipart/form-data">
          <?= csrf_field() ?>
          <div class="form-group" style="margin-bottom: 1rem;">
            <label class="form-label" for="ktp_image">Unggah Foto KTP (JPG/PNG/WEBP, maks. 2MB)</label>
            <input type="file" id="ktp_image" name="ktp_image" class="form-control" accept="image/*" required>
          </div>
          <button type="submit" class="btn btn-primary">
            <?= $vStatus === 'pending' ? 'Unggah Ulang KTP' : 'Kirim Verifikasi KTP' ?>
          </button>
        </form>
      <?php endif; ?>
    </div>
  </div>
<?php endif; ?>
<?= $this->endSection() ?>
