<?php
$role = session()->get('user_role') ?? 'petani';
$currentUri = trim(uri_string(), '/');
$userName = session()->get('user_name') ?? 'Pengguna';
$userInitials = session()->get('user_initials') ?? 'AG';

$roleLabels = [
    'petani'   => 'PETANI',
    'supplier' => 'SUPPLIER',
    'buyer'    => 'BUYER',
    'admin'    => 'ADMIN',
];

$roleSubtitles = [
    'petani'   => 'Petani (Produsen & Penjual)',
    'supplier' => 'Penyedia Saprotan',
    'buyer'    => 'Pembeli Hasil Tani',
    'admin'    => 'Administrator Sistem',
];

$isActive = static function (string $prefix) use ($currentUri): string {
    return str_starts_with($currentUri, $prefix) ? 'active' : '';
};
?>
<aside class="app-sidebar" id="appSidebar">
  <div class="sidebar-header">
    <a href="<?= base_url($role . '/dashboard') ?>" class="sidebar-brand">
      <div class="brand-icon">
        <svg class="icon-svg" viewBox="0 0 24 24"><path d="M12 2a10 10 0 0 1 10 10c0 5.523-4.477 10-10 10S2 17.523 2 12A10 10 0 0 1 12 2z"/><path d="M12 18V8"/><path d="M12 12c-2.5-2.5-4-1-5 1"/><path d="M12 9c2.5-2.5 4-1 5 1"/></svg>
      </div>
      <span class="brand-title">Agri<span>Link</span></span>
    </a>
  </div>

  <div class="sidebar-role-indicator">
    <span class="role-info-label">Peran Aktif</span>
    <span class="role-info-value"><?= esc($roleLabels[$role] ?? strtoupper($role)) ?></span>
  </div>

  <nav class="sidebar-nav">
    <?php if ($role === 'petani'): ?>
      <div class="nav-section-title">Usaha Tani</div>

      <a href="<?= base_url('petani/dashboard') ?>" class="nav-item <?= $isActive('petani/dashboard') ?>">
        <svg class="icon-svg" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
        <span>Dashboard Petani</span>
      </a>

      <a href="<?= base_url('petani/lahan') ?>" class="nav-item <?= $isActive('petani/lahan') ?>">
        <svg class="icon-svg" viewBox="0 0 24 24"><polygon points="1 6 1 22 8 18 16 22 23 18 23 2 16 6 8 2 1 6"/><line x1="8" y1="2" x2="8" y2="18"/><line x1="16" y1="6" x2="16" y2="22"/></svg>
        <span>Perencanaan Lahan</span>
      </a>

      <a href="<?= base_url('petani/estimasi') ?>" class="nav-item <?= $isActive('petani/estimasi') ?>">
        <svg class="icon-svg" viewBox="0 0 24 24"><rect x="4" y="2" width="16" height="20" rx="2"/><line x1="8" y1="6" x2="16" y2="6"/><line x1="8" y1="10" x2="16" y2="10"/><line x1="8" y1="14" x2="12" y2="14"/></svg>
        <span>Estimasi Modal</span>
      </a>

      <a href="<?= base_url('petani/saprotan') ?>" class="nav-item <?= $isActive('petani/saprotan') ?>">
        <svg class="icon-svg" viewBox="0 0 24 24"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
        <span>Marketplace Saprotan</span>
      </a>

      <a href="<?= base_url('petani/panen') ?>" class="nav-item <?= $isActive('petani/panen') ?>">
        <svg class="icon-svg" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
        <span>Pencatatan Panen</span>
      </a>

      <a href="<?= base_url('petani/pasar') ?>" class="nav-item <?= $isActive('petani/pasar') ?>">
        <svg class="icon-svg" viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
        <span>Pasar Hasil Tani (Jual)</span>
      </a>

      <a href="<?= base_url('petani/pesanan') ?>" class="nav-item <?= $isActive('petani/pesanan') ?>">
        <svg class="icon-svg" viewBox="0 0 24 24"><polyline points="22 12 16 12 14 15 10 15 8 12 2 12"/><path d="M5.45 5.11L2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z"/></svg>
        <span>Pesanan & Transaksi</span>
      </a>

      <a href="<?= base_url('petani/langganan') ?>" class="nav-item <?= $isActive('petani/langganan') ?>">
        <svg class="icon-svg" viewBox="0 0 24 24"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
        <span>Status Langganan</span>
      </a>

    <?php elseif ($role === 'supplier'): ?>
      <div class="nav-section-title">Supplier</div>

      <a href="<?= base_url('supplier/dashboard') ?>" class="nav-item <?= $isActive('supplier/dashboard') ?>">
        <svg class="icon-svg" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
        <span>Dashboard Supplier</span>
      </a>

      <a href="<?= base_url('supplier/katalog') ?>" class="nav-item <?= $isActive('supplier/katalog') ?>">
        <svg class="icon-svg" viewBox="0 0 24 24"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
        <span>Katalog Produk</span>
      </a>

      <a href="<?= base_url('supplier/pesanan') ?>" class="nav-item <?= $isActive('supplier/pesanan') ?>">
        <svg class="icon-svg" viewBox="0 0 24 24"><polyline points="22 12 16 12 14 15 10 15 8 12 2 12"/><path d="M5.45 5.11L2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z"/></svg>
        <span>Pesanan Masuk</span>
      </a>

    <?php elseif ($role === 'buyer'): ?>
      <div class="nav-section-title">Buyer</div>

      <a href="<?= base_url('buyer/dashboard') ?>" class="nav-item <?= $isActive('buyer/dashboard') ?>">
        <svg class="icon-svg" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
        <span>Dashboard Buyer</span>
      </a>

      <a href="<?= base_url('buyer/katalog') ?>" class="nav-item <?= $isActive('buyer/katalog') ?>">
        <svg class="icon-svg" viewBox="0 0 24 24"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
        <span>Katalog Hasil Tani</span>
      </a>

      <a href="<?= base_url('buyer/pesanan') ?>" class="nav-item <?= $isActive('buyer/pesanan') ?>">
        <svg class="icon-svg" viewBox="0 0 24 24"><polyline points="22 12 16 12 14 15 10 15 8 12 2 12"/><path d="M5.45 5.11L2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z"/></svg>
        <span>Pesanan Saya</span>
      </a>

    <?php elseif ($role === 'admin'): ?>
      <div class="nav-section-title">Administrasi</div>

      <a href="<?= base_url('admin/dashboard') ?>" class="nav-item <?= $isActive('admin/dashboard') ?>">
        <svg class="icon-svg" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
        <span>Dashboard Admin</span>
      </a>

      <a href="<?= base_url('admin/users') ?>" class="nav-item <?= $isActive('admin/users') ?>">
        <svg class="icon-svg" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
        <span>Kelola Pengguna</span>
      </a>

      <a href="<?= base_url('admin/moderasi') ?>" class="nav-item <?= $isActive('admin/moderasi') ?>">
        <svg class="icon-svg" viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
        <span>Moderasi Listing</span>
      </a>

      <a href="<?= base_url('admin/audit') ?>" class="nav-item <?= $isActive('admin/audit') ?>">
        <svg class="icon-svg" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
        <span>Audit Log</span>
      </a>
    <?php endif; ?>

    <div class="nav-section-title" style="margin-top: 1rem;">Akun</div>
    <a href="<?= base_url('profile') ?>" class="nav-item <?= $isActive('profile') ?>">
      <svg class="icon-svg" viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
      <span>Profil Saya</span>
    </a>
    <a href="<?= base_url('logout') ?>" class="nav-item">
      <svg class="icon-svg" viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
      <span>Keluar</span>
    </a>
  </nav>

  <div class="sidebar-footer">
    <div class="sidebar-user-card">
      <div class="user-avatar-circle"><?= esc($userInitials) ?></div>
      <div class="user-text-meta">
        <div class="user-display-name"><?= esc($userName) ?></div>
        <div class="user-subrole"><?= esc($roleSubtitles[$role] ?? $role) ?></div>
      </div>
    </div>
  </div>
</aside>
