<div id="toastAlerts" style="position: fixed; top: 1.25rem; right: 1.25rem; z-index: 9999; display: flex; flex-direction: column; gap: 0.5rem; max-width: 380px; width: calc(100% - 2.5rem); pointer-events: none;">
<?php if (session()->getFlashdata('success')): ?>
  <div class="alert alert-success" style="pointer-events: auto; padding: 0.85rem 1rem; border-radius: var(--radius-md); background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; font-size: 0.875rem; box-shadow: var(--shadow-lg); display: flex; align-items: center; justify-content: space-between; gap: 0.75rem;">
    <span><?= esc(session()->getFlashdata('success')) ?></span>
    <button type="button" onclick="this.parentElement.remove()" style="background:none;border:none;color:inherit;cursor:pointer;font-size:1.1rem;line-height:1;">&times;</button>
  </div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
  <div class="alert alert-danger" style="pointer-events: auto; padding: 0.85rem 1rem; border-radius: var(--radius-md); background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; font-size: 0.875rem; box-shadow: var(--shadow-lg); display: flex; align-items: center; justify-content: space-between; gap: 0.75rem;">
    <span><?= esc(session()->getFlashdata('error')) ?></span>
    <button type="button" onclick="this.parentElement.remove()" style="background:none;border:none;color:inherit;cursor:pointer;font-size:1.1rem;line-height:1;">&times;</button>
  </div>
<?php endif; ?>

<?php if (session()->getFlashdata('errors')): ?>
  <div class="alert alert-danger" style="pointer-events: auto; padding: 0.85rem 1rem; border-radius: var(--radius-md); background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; font-size: 0.875rem; box-shadow: var(--shadow-lg);">
    <ul style="margin: 0; padding-left: 1.25rem;">
      <?php foreach ((array) session()->getFlashdata('errors') as $err): ?>
        <li><?= esc($err) ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>
</div>
<script>
  setTimeout(() => {
    const t = document.getElementById('toastAlerts');
    if (t) t.remove();
  }, 4000);
</script>
