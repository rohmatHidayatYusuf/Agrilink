<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row g-4">
  <div class="col-lg-7">
    <div class="card border shadow-sm">
      <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <h3 class="h6 fw-bold mb-0">Informasi Profil</h3>
        <span class="badge text-bg-primary"><?= esc(strtoupper($user['role'] ?? '')) ?></span>
      </div>
      <div class="card-body">
        <form action="<?= base_url('profile') ?>" method="post">
          <?= csrf_field() ?>
          <div class="row g-3 mb-3">
            <div class="col-sm-6">
              <label class="form-label small fw-semibold">Username</label>
              <input type="text" class="form-control" value="<?= esc($user['username'] ?? '') ?>" disabled>
            </div>
            <div class="col-sm-6">
              <label class="form-label small fw-semibold">Email</label>
              <input type="email" class="form-control" value="<?= esc($user['email'] ?? '') ?>" disabled>
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold" for="nama_lengkap">Nama Lengkap</label>
            <input type="text" id="nama_lengkap" name="nama_lengkap" class="form-control" value="<?= esc(old('nama_lengkap', $user['nama_lengkap'] ?? '')) ?>" required>
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold" for="telepon">Telepon</label>
            <input type="text" id="telepon" name="telepon" class="form-control" value="<?= esc(old('telepon', $user['telepon'] ?? '')) ?>">
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold" for="alamat">Alamat</label>
            <textarea id="alamat" name="alamat" class="form-control" rows="3"><?= esc(old('alamat', $user['alamat'] ?? '')) ?></textarea>
          </div>
          <div class="mb-4">
            <label class="form-label small fw-semibold" for="new_password">Kata Sandi Baru (opsional)</label>
            <input type="password" id="new_password" name="new_password" class="form-control" placeholder="Kosongkan jika tidak ingin mengubah">
          </div>
          <button type="submit" class="btn btn-primary">
            <i class="bi bi-check-lg me-1"></i> Simpan Perubahan
          </button>
        </form>
      </div>
    </div>
  </div>

  <?php if (in_array($user['role'] ?? '', ['petani', 'supplier'], true)): ?>
    <?php
      $vStatus = $user['verification_status'] ?? 'unverified';
      $vLabels = [
          'unverified' => ['Belum Verifikasi', 'text-bg-secondary'],
          'pending'    => ['Menunggu Verifikasi Admin', 'text-bg-warning'],
          'verified'   => ['Terverifikasi', 'text-bg-success'],
          'rejected'   => ['Ditolak', 'text-bg-danger'],
      ];
      [$vText, $vBadge] = $vLabels[$vStatus] ?? ['Belum Verifikasi', 'text-bg-secondary'];
    ?>
    <div class="col-lg-5">
      <div class="card border shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
          <h3 class="h6 fw-bold mb-0">Verifikasi Akun (KTP)</h3>
          <span class="badge <?= $vBadge ?>"><?= esc($vText) ?></span>
        </div>
        <div class="card-body">
          <p class="small text-secondary mb-3">
            Untuk dapat mengupload atau menjual produk di AgriLink, akun Anda harus terverifikasi dengan mengunggah foto KTP.
          </p>

          <?php if ($vStatus === 'rejected' && ! empty($user['verification_notes'])): ?>
            <div class="alert alert-danger small mb-3">
              <strong>Alasan Penolakan:</strong> <?= esc($user['verification_notes']) ?>
            </div>
          <?php endif; ?>

          <?php if (! empty($user['ktp_image'])): ?>
            <div class="mb-3">
              <div class="small text-secondary mb-1">Foto KTP Terunggah:</div>
              <img src="<?= base_url($user['ktp_image']) ?>" alt="KTP" class="img-fluid rounded border" style="max-width: 280px;">
            </div>
          <?php endif; ?>

          <?php if ($vStatus !== 'verified'): ?>
            <form action="<?= base_url('profile/ktp') ?>" method="post" enctype="multipart/form-data">
              <?= csrf_field() ?>
              <div class="mb-3">
                <label class="form-label small fw-semibold" for="ktp_image">Unggah Foto KTP (JPG/PNG/WEBP, maks. 2MB)</label>
                <input type="file" id="ktp_image" name="ktp_image" class="form-control" accept="image/*" required>
              </div>
              <button type="submit" class="btn btn-primary w-100">
                <i class="bi bi-upload me-1"></i>
                <?= $vStatus === 'pending' ? 'Unggah Ulang KTP' : 'Kirim Verifikasi KTP' ?>
              </button>
            </form>
          <?php endif; ?>
        </div>
      </div>
    </div>
  <?php endif; ?>
</div>
<?= $this->endSection() ?>
