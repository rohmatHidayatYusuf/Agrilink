<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar Akun — AgriLink</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>
<body class="bg-light d-flex align-items-center justify-content-center min-vh-100 p-3">

  <div class="card shadow-sm border rounded-4 w-100" style="max-width: 500px;">
    <div class="card-body p-4 p-sm-5">
      <div class="text-center mb-4">
        <div class="d-inline-flex align-items-center gap-2 mb-3">
          <span class="brand-icon"><i class="bi bi-flower1"></i></span>
          <span class="fw-bold fs-4 text-dark">Agri<span class="text-primary">Link</span></span>
        </div>
        <h1 class="h5 fw-bold text-dark mb-1">Daftar Akun AgriLink</h1>
        <p class="small text-secondary mb-0">Buat akun baru sebagai Petani, Supplier, atau Buyer.</p>
      </div>

      <?= view('partials/alerts') ?>

      <form action="<?= base_url('register') ?>" method="post">
        <?= csrf_field() ?>
        <div class="mb-3">
          <label class="form-label small fw-semibold" for="nama_lengkap">Nama Lengkap / Usaha</label>
          <input type="text" id="nama_lengkap" name="nama_lengkap" class="form-control" value="<?= old('nama_lengkap') ?>" required>
        </div>
        <div class="row g-3 mb-3">
          <div class="col-sm-6">
            <label class="form-label small fw-semibold" for="username">Username</label>
            <input type="text" id="username" name="username" class="form-control" value="<?= old('username') ?>" required>
          </div>
          <div class="col-sm-6">
            <label class="form-label small fw-semibold" for="role">Peran</label>
            <select id="role" name="role" class="form-select" required>
              <option value="petani" <?= old('role') === 'petani' ? 'selected' : '' ?>>Petani</option>
              <option value="supplier" <?= old('role') === 'supplier' ? 'selected' : '' ?>>Supplier Saprotan</option>
              <option value="buyer" <?= old('role') === 'buyer' ? 'selected' : '' ?>>Buyer Hasil Tani</option>
            </select>
          </div>
        </div>
        <div class="row g-3 mb-3">
          <div class="col-sm-6">
            <label class="form-label small fw-semibold" for="email">Email</label>
            <input type="email" id="email" name="email" class="form-control" value="<?= old('email') ?>" required>
          </div>
          <div class="col-sm-6">
            <label class="form-label small fw-semibold" for="telepon">Nomor Telepon</label>
            <input type="text" id="telepon" name="telepon" class="form-control" value="<?= old('telepon') ?>">
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label small fw-semibold" for="alamat">Alamat</label>
          <textarea id="alamat" name="alamat" class="form-control" rows="2"><?= old('alamat') ?></textarea>
        </div>
        <div class="mb-4">
          <label class="form-label small fw-semibold" for="password">Kata Sandi (min. 6 karakter)</label>
          <input type="password" id="password" name="password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary w-100 fw-semibold py-2">
          <i class="bi bi-person-plus me-1"></i> Daftar
        </button>
      </form>

      <div class="text-center small text-secondary mt-3">
        Sudah punya akun? <a href="<?= base_url('login') ?>" class="text-primary fw-semibold text-decoration-none">Masuk</a>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
