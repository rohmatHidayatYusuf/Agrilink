<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row g-3 mb-4">
  <div class="col-md-6">
    <div class="metric-card">
      <div class="d-flex justify-content-between align-items-center">
        <span class="metric-label">Penawaran Hasil Tani Aktif</span>
        <span class="metric-icon-wrap bg-success-subtle text-success"><i class="bi bi-shop"></i></span>
      </div>
      <div class="metric-value"><?= esc($activeListings) ?></div>
      <div class="metric-sub">Siap dipesan di katalog</div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="metric-card">
      <div class="d-flex justify-content-between align-items-center">
        <span class="metric-label">Total Pesanan Saya</span>
        <span class="metric-icon-wrap bg-info-subtle text-info"><i class="bi bi-bag-check"></i></span>
      </div>
      <div class="metric-value"><?= esc($totalOrders) ?></div>
      <div class="metric-sub">Riwayat pembelian</div>
    </div>
  </div>
</div>

<div class="card border shadow-sm">
  <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
    <h3 class="h6 fw-bold mb-0">Pesanan Terbaru Saya</h3>
    <a href="<?= base_url('buyer/katalog') ?>" class="btn btn-primary btn-sm">
      <i class="bi bi-cart3 me-1"></i> Belanja Hasil Tani
    </a>
  </div>
  <div class="card-body p-0">
    <?php if (empty($recentOrders)): ?>
      <p class="text-secondary small p-4 mb-0">Belum ada pesanan.</p>
    <?php else: ?>
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-light">
            <tr>
              <th>No. Pesanan</th>
              <th>Petani Penjual</th>
              <th>Total</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($recentOrders as $order): ?>
              <tr>
                <td><strong><?= esc($order['order_number']) ?></strong></td>
                <td><?= esc($order['seller_name']) ?></td>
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
