<header class="navbar navbar-expand bg-white border-bottom sticky-top px-3 px-md-4 py-2" style="min-height: 64px; z-index: 1020;">
  <div class="container-fluid px-0 d-flex align-items-center justify-content-between gap-2">
    <div class="d-flex align-items-center gap-3 min-w-0">
      <button
        type="button"
        id="sidebarToggleBtn"
        class="btn btn-outline-secondary btn-sm d-lg-none d-inline-flex align-items-center justify-content-center"
        data-bs-toggle="offcanvas"
        data-bs-target="#appSidebar"
        aria-controls="appSidebar"
        aria-label="Buka Menu Navigasi"
      >
        <i class="bi bi-list fs-5"></i>
      </button>
      <div class="min-w-0">
        <h1 class="h5 fw-bold mb-0 text-dark text-truncate"><?= esc($title ?? 'Dashboard') ?></h1>
        <?php if (! empty($subtitle)): ?>
          <p class="small text-secondary mb-0 text-truncate"><?= esc($subtitle) ?></p>
        <?php endif; ?>
      </div>
    </div>

    <div class="d-flex align-items-center gap-2 flex-shrink-0">
      <a href="<?= base_url('profile') ?>" class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-1">
        <i class="bi bi-person"></i>
        <span class="d-none d-sm-inline">Profil</span>
      </a>
      <a href="<?= base_url('logout') ?>" class="btn btn-outline-danger btn-sm d-inline-flex align-items-center gap-1">
        <i class="bi bi-box-arrow-right"></i>
        <span class="d-none d-sm-inline">Keluar</span>
      </a>
    </div>
  </div>
</header>
