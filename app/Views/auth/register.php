<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar Akun — AgriLink</title>
  <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
  <style>
    .auth-page-wrapper {
      min-height: 100vh;
      width: 100vw;
      display: flex;
      align-items: center;
      justify-content: center;
      background: var(--slate-50);
      padding: 1.5rem;
    }
    .auth-card {
      background: #ffffff;
      border: 1px solid var(--slate-200);
      border-radius: var(--radius-xl);
      max-width: 480px;
      width: 100%;
      padding: 2rem;
      box-shadow: var(--shadow-lg);
    }
  </style>
</head>
<body>
  <div class="auth-page-wrapper">
    <div class="auth-card">
      <div style="text-align: center; margin-bottom: 1.5rem;">
        <h2 style="font-size: 1.25rem; color: var(--slate-900); margin-bottom: 0.25rem;">Daftar Akun AgriLink</h2>
        <p style="font-size: 0.82rem; color: var(--slate-500);">Buat akun baru sebagai Petani, Supplier, atau Buyer.</p>
      </div>

      <?= view('partials/alerts') ?>

      <form action="<?= base_url('register') ?>" method="post">
        <?= csrf_field() ?>
        <div class="form-group" style="margin-bottom: 0.75rem;">
          <label class="form-label" for="nama_lengkap">Nama Lengkap / Usaha</label>
          <input type="text" id="nama_lengkap" name="nama_lengkap" class="form-control" value="<?= old('nama_lengkap') ?>" required>
        </div>
        <div class="form-group" style="margin-bottom: 0.75rem;">
          <label class="form-label" for="username">Username</label>
          <input type="text" id="username" name="username" class="form-control" value="<?= old('username') ?>" required>
        </div>
        <div class="form-group" style="margin-bottom: 0.75rem;">
          <label class="form-label" for="email">Email</label>
          <input type="email" id="email" name="email" class="form-control" value="<?= old('email') ?>" required>
        </div>
        <div class="form-group" style="margin-bottom: 0.75rem;">
          <label class="form-label" for="role">Peran</label>
          <select id="role" name="role" class="form-control" required>
            <option value="petani" <?= old('role') === 'petani' ? 'selected' : '' ?>>Petani</option>
            <option value="supplier" <?= old('role') === 'supplier' ? 'selected' : '' ?>>Supplier Saprotan</option>
            <option value="buyer" <?= old('role') === 'buyer' ? 'selected' : '' ?>>Buyer Hasil Tani</option>
          </select>
        </div>
        <div class="form-group" style="margin-bottom: 0.75rem;">
          <label class="form-label" for="telepon">Nomor Telepon</label>
          <input type="text" id="telepon" name="telepon" class="form-control" value="<?= old('telepon') ?>">
        </div>
        <div class="form-group" style="margin-bottom: 0.75rem;">
          <label class="form-label" for="alamat">Alamat</label>
          <textarea id="alamat" name="alamat" class="form-control" rows="2"><?= old('alamat') ?></textarea>
        </div>
        <div class="form-group" style="margin-bottom: 1.15rem;">
          <label class="form-label" for="password">Kata Sandi (min. 6 karakter)</label>
          <input type="password" id="password" name="password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center;">Daftar</button>
      </form>

      <div style="text-align: center; font-size: 0.82rem; color: var(--slate-500); margin-top: 1rem;">
        Sudah punya akun? <a href="<?= base_url('login') ?>" style="color: var(--primary-600); font-weight: 600; text-decoration: none;">Masuk</a>
      </div>
    </div>
  </div>
</body>
</html>
