<div id="toastAlerts" class="position-fixed top-0 end-0 p-3 d-flex flex-column gap-2" style="z-index: 1080; max-width: 400px; width: 100%; pointer-events: none;">
  <?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show shadow-sm mb-0 d-flex align-items-center gap-2" role="alert" style="pointer-events: auto;">
      <i class="bi bi-check-circle-fill flex-shrink-0"></i>
      <span class="small flex-grow-1"><?= esc(session()->getFlashdata('success')) ?></span>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
  <?php endif; ?>

  <?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show shadow-sm mb-0 d-flex align-items-center gap-2" role="alert" style="pointer-events: auto;">
      <i class="bi bi-exclamation-triangle-fill flex-shrink-0"></i>
      <span class="small flex-grow-1"><?= esc(session()->getFlashdata('error')) ?></span>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
  <?php endif; ?>

  <?php if (session()->getFlashdata('errors')): ?>
    <div class="alert alert-danger alert-dismissible fade show shadow-sm mb-0" role="alert" style="pointer-events: auto;">
      <div class="d-flex align-items-start gap-2">
        <i class="bi bi-exclamation-triangle-fill flex-shrink-0 mt-1"></i>
        <ul class="mb-0 ps-3 small flex-grow-1">
          <?php foreach ((array) session()->getFlashdata('errors') as $err): ?>
            <li><?= esc($err) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
  <?php endif; ?>
</div>
<script>
  setTimeout(() => {
    const t = document.getElementById('toastAlerts');
    if (t) t.remove();
  }, 4500);
</script>
