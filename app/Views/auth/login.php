<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Masuk — AgriLink</title>
  <meta name="description" content="Masuk ke platform terintegrasi pengelolaan usaha pertanian AgriLink.">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>
<body class="bg-light d-flex align-items-center justify-content-center min-vh-100 p-3">

  <div class="card shadow-sm border rounded-4 w-100" style="max-width: 440px;">
    <div class="card-body p-4 p-sm-5">
      <div class="text-center mb-4">
        <div class="d-inline-flex align-items-center gap-2 mb-3">
          <span class="brand-icon"><i class="bi bi-flower1"></i></span>
          <span class="fw-bold fs-4 text-dark">Agri<span class="text-primary">Link</span></span>
        </div>
        <h1 class="h5 fw-bold text-dark mb-1">Masuk ke Sistem AgriLink</h1>
        <p class="small text-secondary mb-0">Masuk dengan akun Anda untuk mengelola usaha tani.</p>
      </div>

      <?= view('partials/alerts') ?>

      <form action="<?= base_url('login') ?>" method="post" class="mb-4">
        <?= csrf_field() ?>
        <div class="mb-3">
          <label class="form-label small fw-semibold" for="identity">Email atau Username</label>
          <input type="text" id="identity" name="identity" class="form-control" value="<?= old('identity') ?>" placeholder="contoh: petani@agrilink.id" required>
        </div>
        <div class="mb-3">
          <label class="form-label small fw-semibold" for="password">Kata Sandi</label>
          <input type="password" id="password" name="password" class="form-control" placeholder="••••••••" required>
        </div>
        <button type="submit" class="btn btn-primary w-100 fw-semibold py-2">
          <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
        </button>
      </form>

      <div class="text-center small text-secondary">
        Belum punya akun? <a href="<?= base_url('register') ?>" class="text-primary fw-semibold text-decoration-none">Daftar Sekarang</a>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
