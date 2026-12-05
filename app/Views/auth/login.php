<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Masuk — AgriLink</title>
  <meta name="description" content="Masuk ke platform terintegrasi pengelolaan usaha pertanian AgriLink.">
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
      max-width: 460px;
      width: 100%;
      padding: 2.25rem 2rem;
      box-shadow: var(--shadow-lg);
    }
    .auth-header {
      text-align: center;
      margin-bottom: 1.5rem;
    }
    .auth-logo {
      display: inline-flex;
      align-items: center;
      gap: 0.75rem;
      margin-bottom: 0.75rem;
    }
    .role-selection-box {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 0.5rem;
      margin-bottom: 1.5rem;
    }
    .role-select-card {
      border: 1px solid var(--slate-200);
      border-radius: var(--radius-md);
      padding: 0.75rem;
      text-align: center;
      cursor: pointer;
      text-decoration: none;
      color: var(--slate-700);
      transition: all var(--transition-fast);
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 0.35rem;
    }
    .role-select-card:hover {
      border-color: var(--primary-600);
      background: var(--primary-50);
      color: var(--primary-800);
    }
  </style>
</head>
<body>

  <div class="auth-page-wrapper">
    <div class="auth-card">
      <div class="auth-header">
        <div class="auth-logo">
          <div class="brand-icon">
            <svg class="icon-svg" viewBox="0 0 24 24"><path d="M12 2a10 10 0 0 1 10 10c0 5.523-4.477 10-10 10S2 17.523 2 12A10 10 0 0 1 12 2z"/><path d="M12 18V8"/><path d="M12 12c-2.5-2.5-4-1-5 1"/><path d="M12 9c2.5-2.5 4-1 5 1"/></svg>
          </div>
          <span class="brand-title">Agri<span>Link</span></span>
        </div>
        <h2 style="font-size: 1.25rem; color: var(--slate-900); margin-bottom: 0.25rem;">Masuk ke Sistem AgriLink</h2>
        <p style="font-size: 0.82rem; color: var(--slate-500);">Masuk dengan akun Anda atau pilih peran demo di bawah.</p>
      </div>

      <?= view('partials/alerts') ?>

      <form action="<?= base_url('login') ?>" method="post" style="margin-bottom: 1.5rem;">
        <?= csrf_field() ?>
        <div class="form-group" style="margin-bottom: 0.85rem;">
          <label class="form-label" for="identity">Email atau Username</label>
          <input type="text" id="identity" name="identity" class="form-control" value="<?= old('identity') ?>" placeholder="contoh: petani@agrilink.id" required>
        </div>
        <div class="form-group" style="margin-bottom: 1rem;">
          <label class="form-label" for="password">Kata Sandi</label>
          <input type="password" id="password" name="password" class="form-control" placeholder="••••••••" required>
        </div>
        <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center;">Masuk</button>
      </form>

      <div style="font-size: 0.76rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: var(--slate-400); margin-bottom: 0.65rem;">
        Masuk Cepat Sesuai Hak Akses (Demo Persona):
      </div>

      <div class="role-selection-box">
        <a href="<?= base_url('demo-login/petani') ?>" class="role-select-card">
          <svg class="icon-svg" viewBox="0 0 24 24"><polygon points="1 6 1 22 8 18 16 22 23 18 23 2 16 6 8 2 1 6"/></svg>
          <div style="font-weight: 700; font-size: 0.85rem;">Petani</div>
          <div style="font-size: 0.7rem; color: var(--slate-500);">Pak Budi Santoso</div>
        </a>

        <a href="<?= base_url('demo-login/supplier') ?>" class="role-select-card">
          <svg class="icon-svg" viewBox="0 0 24 24"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/></svg>
          <div style="font-weight: 700; font-size: 0.85rem;">Supplier</div>
          <div style="font-size: 0.7rem; color: var(--slate-500);">CV Tani Makmur</div>
        </a>

        <a href="<?= base_url('demo-login/buyer') ?>" class="role-select-card">
          <svg class="icon-svg" viewBox="0 0 24 24"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
          <div style="font-weight: 700; font-size: 0.85rem;">Buyer</div>
          <div style="font-size: 0.7rem; color: var(--slate-500);">Resto Segar Nusantara</div>
        </a>

        <a href="<?= base_url('demo-login/admin') ?>" class="role-select-card">
          <svg class="icon-svg" viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
          <div style="font-weight: 700; font-size: 0.85rem;">Admin</div>
          <div style="font-size: 0.7rem; color: var(--slate-500);">Pengawas Sistem</div>
        </a>
      </div>

      <div style="text-align: center; font-size: 0.82rem; color: var(--slate-500);">
        Belum punya akun? <a href="<?= base_url('register') ?>" style="color: var(--primary-600); font-weight: 600; text-decoration: none;">Daftar Sekarang</a>
      </div>
    </div>
  </div>

</body>
</html>
