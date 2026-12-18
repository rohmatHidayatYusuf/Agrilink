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
<aside class="app-sidebar offcanvas-lg offcanvas-start bg-white border-end d-flex flex-column flex-shrink-0" tabindex="-1" id="appSidebar" aria-labelledby="appSidebarLabel">
  <div class="offcanvas-header d-lg-none border-bottom">
    <a href="<?= base_url($role . '/dashboard') ?>" class="d-flex align-items-center gap-2 text-decoration-none">
      <span class="brand-icon"><i class="bi bi-flower1"></i></span>
      <span class="brand-title fw-bold fs-5 text-dark">Agri<span class="text-primary">Link</span></span>
    </a>
    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" data-bs-target="#appSidebar" aria-label="Tutup Menu"></button>
  </div>

  <div class="sidebar-header d-none d-lg-flex align-items-center px-3 border-bottom" style="height: 64px;">
    <a href="<?= base_url($role . '/dashboard') ?>" class="d-flex align-items-center gap-2 text-decoration-none">
      <span class="brand-icon"><i class="bi bi-flower1"></i></span>
      <span class="brand-title fw-bold fs-5 text-dark" id="appSidebarLabel">Agri<span class="text-primary">Link</span></span>
    </a>
  </div>

  <div class="px-3 pt-3 pb-2">
    <div class="d-flex align-items-center justify-content-between px-3 py-2 rounded-3 bg-success-subtle border border-success-subtle">
      <span class="small fw-semibold text-success-emphasis">Peran Aktif</span>
      <span class="badge text-bg-primary"><?= esc($roleLabels[$role] ?? strtoupper($role)) ?></span>
    </div>
  </div>

  <nav class="sidebar-nav nav nav-pills flex-column gap-1 px-3 py-2 flex-grow-1 overflow-y-auto">
    <?php if ($role === 'petani'): ?>
      <div class="nav-section-title">Usaha Tani</div>

      <a href="<?= base_url('petani/dashboard') ?>" class="nav-link <?= $isActive('petani/dashboard') ?>">
        <i class="bi bi-grid-1x2"></i>
        <span>Dashboard Petani</span>
      </a>
      <a href="<?= base_url('petani/lahan') ?>" class="nav-link <?= $isActive('petani/lahan') ?>">
        <i class="bi bi-map"></i>
        <span>Perencanaan Lahan</span>
      </a>
      <a href="<?= base_url('petani/estimasi') ?>" class="nav-link <?= $isActive('petani/estimasi') ?>">
        <i class="bi bi-calculator"></i>
        <span>Estimasi Modal</span>
      </a>
      <a href="<?= base_url('petani/saprotan') ?>" class="nav-link <?= $isActive('petani/saprotan') ?>">
        <i class="bi bi-cart3"></i>
        <span>Marketplace Saprotan</span>
      </a>
      <a href="<?= base_url('petani/panen') ?>" class="nav-link <?= $isActive('petani/panen') ?>">
        <i class="bi bi-clipboard2-data"></i>
        <span>Pencatatan Panen</span>
      </a>
      <a href="<?= base_url('petani/pasar') ?>" class="nav-link <?= $isActive('petani/pasar') ?>">
        <i class="bi bi-shop"></i>
        <span>Pasar Hasil Tani (Jual)</span>
      </a>
      <a href="<?= base_url('petani/pesanan') ?>" class="nav-link <?= $isActive('petani/pesanan') ?>">
        <i class="bi bi-inbox"></i>
        <span>Pesanan &amp; Transaksi</span>
      </a>

    <?php elseif ($role === 'supplier'): ?>
      <div class="nav-section-title">Supplier</div>

      <a href="<?= base_url('supplier/dashboard') ?>" class="nav-link <?= $isActive('supplier/dashboard') ?>">
        <i class="bi bi-grid-1x2"></i>
        <span>Dashboard Supplier</span>
      </a>
      <a href="<?= base_url('supplier/katalog') ?>" class="nav-link <?= $isActive('supplier/katalog') ?>">
        <i class="bi bi-box-seam"></i>
        <span>Katalog Produk</span>
      </a>
      <a href="<?= base_url('supplier/pesanan') ?>" class="nav-link <?= $isActive('supplier/pesanan') ?>">
        <i class="bi bi-inbox"></i>
        <span>Pesanan Masuk</span>
      </a>

    <?php elseif ($role === 'buyer'): ?>
      <div class="nav-section-title">Buyer</div>

      <a href="<?= base_url('buyer/dashboard') ?>" class="nav-link <?= $isActive('buyer/dashboard') ?>">
        <i class="bi bi-grid-1x2"></i>
        <span>Dashboard Buyer</span>
      </a>
      <a href="<?= base_url('buyer/katalog') ?>" class="nav-link <?= $isActive('buyer/katalog') ?>">
        <i class="bi bi-cart3"></i>
        <span>Katalog Hasil Tani</span>
      </a>
      <a href="<?= base_url('buyer/pesanan') ?>" class="nav-link <?= $isActive('buyer/pesanan') ?>">
        <i class="bi bi-bag-check"></i>
        <span>Pesanan Saya</span>
      </a>

    <?php elseif ($role === 'admin'): ?>
      <div class="nav-section-title">Administrasi</div>

      <a href="<?= base_url('admin/dashboard') ?>" class="nav-link <?= $isActive('admin/dashboard') ?>">
        <i class="bi bi-grid-1x2"></i>
        <span>Dashboard Admin</span>
      </a>
      <a href="<?= base_url('admin/users') ?>" class="nav-link <?= $isActive('admin/users') ?>">
        <i class="bi bi-people"></i>
        <span>Kelola Pengguna</span>
      </a>
      <a href="<?= base_url('admin/moderasi') ?>" class="nav-link <?= $isActive('admin/moderasi') ?>">
        <i class="bi bi-shield-check"></i>
        <span>Moderasi Listing</span>
      </a>
      <a href="<?= base_url('admin/transaksi') ?>" class="nav-link <?= $isActive('admin/transaksi') ?>">
        <i class="bi bi-credit-card"></i>
        <span>Transaksi Saprotan</span>
      </a>
      <a href="<?= base_url('admin/audit') ?>" class="nav-link <?= $isActive('admin/audit') ?>">
        <i class="bi bi-journal-text"></i>
        <span>Audit Log</span>
      </a>
    <?php endif; ?>

    <div class="nav-section-title mt-3">Akun</div>
    <a href="<?= base_url('profile') ?>" class="nav-link <?= $isActive('profile') ?>">
      <i class="bi bi-person-circle"></i>
      <span>Profil Saya</span>
    </a>
    <a href="<?= base_url('logout') ?>" class="nav-link text-danger">
      <i class="bi bi-box-arrow-right"></i>
      <span>Keluar</span>
    </a>
  </nav>

  <div class="p-3 border-top bg-light bg-opacity-50">
    <div class="d-flex align-items-center gap-2">
      <div class="user-avatar-circle flex-shrink-0"><?= esc($userInitials) ?></div>
      <div class="min-w-0">
        <div class="fw-semibold small text-dark text-truncate"><?= esc($userName) ?></div>
        <div class="text-secondary text-truncate" style="font-size: 0.75rem;"><?= esc($roleSubtitles[$role] ?? $role) ?></div>
      </div>
    </div>
  </div>
</aside>
