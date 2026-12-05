<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="card">
  <div class="card-header">
    <h3>Riwayat Audit Log</h3>
  </div>
  <div class="card-body">
    <?php if (empty($logs)): ?>
      <p style="color: var(--slate-500);">Belum ada catatan audit.</p>
    <?php else: ?>
      <div class="table-responsive">
        <table class="data-table">
          <thead>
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
                <td>#<?= esc($log['id']) ?></td>
                <td><?= esc($log['admin_name'] ?? 'System') ?></td>
                <td><strong><?= esc($log['action']) ?></strong></td>
                <td><?= esc($log['target_type']) ?> #<?= esc($log['target_id']) ?></td>
                <td><?= esc($log['details']) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</div>
<?= $this->endSection() ?>
