<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="stats-grid">
  <div class="metric-card">
    <div class="metric-header"><span class="metric-label">Total Pengguna</span></div>
    <div class="metric-value"><?= esc($totalUsers) ?></div>
    <div class="metric-sub">Terdaftar di sistem</div>
  </div>
  <div class="metric-card">
    <div class="metric-header"><span class="metric-label">Transaksi Saprotan</span></div>
    <div class="metric-value"><?= esc($totalSupplyOrders) ?></div>
    <div class="metric-sub">Pesanan ke supplier</div>
  </div>
  <div class="metric-card">
    <div class="metric-header"><span class="metric-label">Transaksi Hasil Tani</span></div>
    <div class="metric-value"><?= esc($totalSalesOrders) ?></div>
    <div class="metric-sub">Pesanan buyer ke petani</div>
  </div>
</div>

<div class="card" style="margin-top: 1.5rem;">
  <div class="card-header">
    <h3>Log Aktivitas Admin Terbaru</h3>
    <a href="<?= base_url('admin/audit') ?>" class="btn btn-outline btn-sm">Lihat Semua</a>
  </div>
  <div class="card-body">
    <?php if (empty($recentLogs)): ?>
      <p style="color: var(--slate-500);">Belum ada catatan audit.</p>
    <?php else: ?>
      <div class="table-responsive">
        <table class="data-table">
          <thead>
            <tr>
              <th>Admin</th>
              <th>Aksi</th>
              <th>Target</th>
              <th>Detail</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($recentLogs as $log): ?>
              <tr>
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
