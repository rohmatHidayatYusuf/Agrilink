<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= esc($title ?? 'Dashboard') ?> — AgriLink</title>
  <meta name="description" content="AgriLink — Platform terintegrasi pengelolaan usaha pertanian.">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
  <?= $this->renderSection('styles') ?>
</head>
<body class="bg-light text-body" data-role="<?= esc(session()->get('user_role') ?? 'petani') ?>">

  <div class="d-flex min-vh-100 w-100">
    <?= view('partials/sidebar') ?>

    <div class="flex-grow-1 d-flex flex-column min-w-0">
      <?= view('partials/header', ['title' => $title ?? 'Dashboard', 'subtitle' => $subtitle ?? '']) ?>

      <main class="flex-grow-1 p-3 p-md-4">
        <div class="container-fluid px-0" style="max-width: 1360px;">
          <?= view('partials/alerts') ?>
          <?= $this->renderSection('content') ?>
        </div>
      </main>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="<?= base_url('assets/js/app.js') ?>"></script>
  <?= $this->renderSection('scripts') ?>
</body>
</html>
