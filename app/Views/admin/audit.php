<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="card border shadow-sm">
  <div class="card-header bg-white py-3">
    <h3 class="h6 fw-bold mb-0">Riwayat Audit Log</h3>
  </div>
  <div class="card-body p-0">
    <?php if (empty($logs)): ?>
      <p class="text-secondary small p-4 mb-0">Belum ada catatan audit.</p>
    <?php else: ?>
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-light">
            <tr>
              <th>ID</th>
              <th>Admin</th>
              <th>Aksi</th>
              <th>Target</th>
              <th>Detail</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($logs as $log): ?>
              <tr>
                <td><span class="text-secondary">#<?= esc($log['id']) ?></span></td>
                <td><?= esc($log['admin_name'] ?? 'System') ?></td>
                <td><strong><?= esc($log['action']) ?></strong></td>
                <td><span class="badge text-bg-light border"><?= esc($log['target_type']) ?> #<?= esc($log['target_id']) ?></span></td>
                <td class="small text-secondary"><?= esc($log['details']) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</div>
<?= $this->endSection() ?>
