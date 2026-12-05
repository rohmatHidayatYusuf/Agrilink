<header class="top-header">
  <div class="header-left">
    <button class="sidebar-toggle-btn" id="sidebarToggleBtn" type="button" aria-label="Toggle Menu">
      <svg class="icon-svg" viewBox="0 0 24 24"><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
    </button>
    <div class="header-title-group">
      <h1><?= esc($title ?? 'Dashboard') ?></h1>
      <?php if (! empty($subtitle)): ?>
        <p><?= esc($subtitle) ?></p>
      <?php endif; ?>
    </div>
  </div>
  <div class="header-right">
    <a href="<?= base_url('profile') ?>" class="btn btn-outline btn-sm">Profil</a>
    <a href="<?= base_url('logout') ?>" class="btn btn-outline btn-sm">Keluar</a>
  </div>
</header>
