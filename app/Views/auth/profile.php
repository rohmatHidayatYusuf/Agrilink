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
<?= $this->endSection() ?>
