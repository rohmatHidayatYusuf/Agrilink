<header class="top-header">
  <div class="header-left">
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
