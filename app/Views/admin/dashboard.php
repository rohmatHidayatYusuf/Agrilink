<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row g-3 mb-4">
  <div class="col-md-4">
    <div class="metric-card">
      <div class="d-flex justify-content-between align-items-center">
        <span class="metric-label">Total Pengguna</span>
        <span class="metric-icon-wrap bg-success-subtle text-success"><i class="bi bi-people"></i></span>
      </div>
      <div class="metric-value"><?= esc($totalUsers) ?></div>
      <div class="metric-sub">Terdaftar di sistem</div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="metric-card">
      <div class="d-flex justify-content-between align-items-center">
        <span class="metric-label">Transaksi Saprotan</span>
        <span class="metric-icon-wrap bg-info-subtle text-info"><i class="bi bi-cart-check"></i></span>
      </div>
      <div class="metric-value"><?= esc($totalSupplyOrders) ?></div>
      <div class="metric-sub">Pesanan ke supplier</div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="metric-card">
      <div class="d-flex justify-content-between align-items-center">
        <span class="metric-label">Transaksi Hasil Tani</span>
        <span class="metric-icon-wrap bg-warning-subtle text-warning"><i class="bi bi-bag-check"></i></span>
      </div>
      <div class="metric-value"><?= esc($totalSalesOrders) ?></div>
      <div class="metric-sub">Pesanan buyer ke petani</div>
    </div>
  </div>
</div>

<div class="card border shadow-sm">
  <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
    <h3 class="h6 fw-bold mb-0">Log Aktivitas Admin Terbaru</h3>
    <a href="<?= base_url('admin/audit') ?>" class="btn btn-outline-primary btn-sm">Lihat Semua</a>
  </div>
  <div class="card-body p-0">
    <?php if (empty($recentLogs)): ?>
      <p class="text-secondary small p-4 mb-0">Belum ada catatan audit.</p>
    <?php else: ?>
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-light">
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
