<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="stats-grid">
  <div class="metric-card">
    <div class="metric-header"><span class="metric-label">Produk Aktif</span></div>
    <div class="metric-value"><?= esc($totalProducts) ?></div>
    <div class="metric-sub">Tersedia di Marketplace</div>
  </div>
  <div class="metric-card">
    <div class="metric-header"><span class="metric-label">Menunggu Konfirmasi</span></div>
    <div class="metric-value"><?= esc($pendingOrders) ?></div>
    <div class="metric-sub">Perlu segera diproses</div>
  </div>
  <div class="metric-card">
    <div class="metric-header"><span class="metric-label">Total Pesanan</span></div>
    <div class="metric-value"><?= esc($totalOrders) ?></div>
    <div class="metric-sub">Semua transaksi</div>
  </div>
</div>

<div class="card" style="margin-top: 1.5rem;">
  <div class="card-header">
    <h3>Pesanan Masuk Terbaru</h3>
    <a href="<?= base_url('supplier/pesanan') ?>" class="btn btn-outline btn-sm">Lihat Semua</a>
  </div>
  <div class="card-body">
    <?php if (empty($recentOrders)): ?>
      <p style="color: var(--slate-500);">Belum ada pesanan masuk.</p>
    <?php else: ?>
      <div class="table-responsive">
        <table class="data-table">
          <thead>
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
                <td><span class="badge badge-primary"><?= esc(str_replace('_', ' ', $order['status'])) ?></span></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</div>
<?= $this->endSection() ?>
