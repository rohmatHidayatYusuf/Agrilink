<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row g-3 mb-4">
  <div class="col-md-4">
    <div class="metric-card">
      <div class="d-flex justify-content-between align-items-center">
        <span class="metric-label">Produk Aktif</span>
        <span class="metric-icon-wrap bg-success-subtle text-success"><i class="bi bi-box-seam"></i></span>
      </div>
      <div class="metric-value"><?= esc($totalProducts) ?></div>
      <div class="metric-sub">Tersedia di Marketplace</div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="metric-card">
      <div class="d-flex justify-content-between align-items-center">
        <span class="metric-label">Menunggu Konfirmasi</span>
        <span class="metric-icon-wrap bg-warning-subtle text-warning"><i class="bi bi-clock-history"></i></span>
      </div>
      <div class="metric-value"><?= esc($pendingOrders) ?></div>
      <div class="metric-sub">Perlu segera diproses</div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="metric-card">
      <div class="d-flex justify-content-between align-items-center">
        <span class="metric-label">Total Pesanan</span>
        <span class="metric-icon-wrap bg-info-subtle text-info"><i class="bi bi-receipt"></i></span>
      </div>
      <div class="metric-value"><?= esc($totalOrders) ?></div>
      <div class="metric-sub">Semua transaksi</div>
    </div>
  </div>
</div>

<div class="card border shadow-sm">
  <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
    <h3 class="h6 fw-bold mb-0">Pesanan Masuk Terbaru</h3>
    <a href="<?= base_url('supplier/pesanan') ?>" class="btn btn-outline-primary btn-sm">Lihat Semua</a>
  </div>
  <div class="card-body p-0">
    <?php if (empty($recentOrders)): ?>
      <p class="text-secondary small p-4 mb-0">Belum ada pesanan masuk.</p>
    <?php else: ?>
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-light">
            <tr>
              <th>No. Pesanan</th>
              <th>Pembeli</th>
              <th>Total</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($recentOrders as $order): ?>
              <tr>
                <td><strong><?= esc($order['order_number']) ?></strong></td>
                <td><?= esc($order['buyer_name']) ?></td>
                <td>Rp <?= number_format((float) $order['total_amount'], 0, ',', '.') ?></td>
                <td><span class="badge text-bg-primary"><?= esc(str_replace('_', ' ', $order['status'])) ?></span></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</div>
<?= $this->endSection() ?>
