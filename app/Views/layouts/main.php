<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= esc($title ?? 'Dashboard') ?> — AgriLink</title>
  <meta name="description" content="AgriLink — Platform terintegrasi pengelolaan usaha pertanian.">
  <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
  <?= $this->renderSection('styles') ?>
</head>
<body data-role="<?= esc(session()->get('user_role') ?? 'petani') ?>">

  <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

  <div class="app-container">
    <?= view('partials/sidebar') ?>

    <main class="app-main">
      <?= view('partials/header', ['title' => $title ?? 'Dashboard', 'subtitle' => $subtitle ?? '']) ?>

      <div class="page-container">
        <?= view('partials/alerts') ?>
        <?= $this->renderSection('content') ?>
      </div>
    </main>
  </div>

  <script src="<?= base_url('assets/js/app.js') ?>"></script>
  <?= $this->renderSection('scripts') ?>
</body>
</html>
