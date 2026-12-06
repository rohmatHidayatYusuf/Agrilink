<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="stats-grid">
  <div class="metric-card">
    <div class="metric-header">
      <span class="metric-label">Total Lahan Aktif</span>
      <div class="metric-icon-wrap primary">
        <svg class="icon-svg" viewBox="0 0 24 24"><polygon points="1 6 1 22 8 18 16 22 23 18 23 2 16 6 8 2 1 6"/></svg>
      </div>
    </div>
    <div class="metric-value"><?= esc($totalFarms) ?></div>
    <div class="metric-sub">Profil lahan terdaftar</div>
  </div>

  <div class="metric-card">
    <div class="metric-header">
      <span class="metric-label">Rencana Tanam Aktif</span>
      <div class="metric-icon-wrap info">
        <svg class="icon-svg" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/></svg>
      </div>
    </div>
    <div class="metric-value"><?= esc($activePlans) ?></div>
    <div class="metric-sub">Sedang berjalan</div>
  </div>

  <div class="metric-card">
    <div class="metric-header">
      <span class="metric-label">Total Hasil Panen</span>
      <div class="metric-icon-wrap success">
        <svg class="icon-svg" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/></svg>
      </div>
    </div>
    <div class="metric-value"><?= number_format((float) $totalHarvest, 0, ',', '.') ?> <span style="font-size: 0.9rem; font-weight: 500;">kg</span></div>
    <div class="metric-sub">Akumulasi produksi</div>
  </div>

  <div class="metric-card">
    <div class="metric-header">
      <span class="metric-label">Penawaran Aktif</span>
      <div class="metric-icon-wrap warning">
        <svg class="icon-svg" viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/></svg>
      </div>
    </div>
    <div class="metric-value"><?= esc($activeListings) ?></div>
    <div class="metric-sub">Tampil di Pasar Hasil Tani</div>
  </div>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(360px, 1fr)); gap: 1.25rem; margin-top: 1.5rem;">
  <div class="card">
    <div class="card-header">
      <h3>Rencana Penanaman Terbaru</h3>
      <a href="<?= base_url('petani/lahan') ?>" class="btn btn-outline btn-sm">Lihat Semua</a>
    </div>
    <div class="card-body">
      <?php if (empty($recentPlans)): ?>
        <p style="color: var(--slate-500); font-size: 0.875rem;">Belum ada rencana penanaman.</p>
      <?php else: ?>
        <div class="table-responsive">
          <table class="data-table">
            <thead>
              <tr>
                <th>Lahan</th>
                <th>Komoditas</th>
                <th>Luas</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($recentPlans as $plan): ?>
                <tr>
                  <td><?= esc($plan['farm_name']) ?></td>
                  <td><strong><?= esc($plan['commodity']) ?></strong></td>
                  <td><?= esc($plan['planned_area']) ?> Ha</td>
                  <td><span class="badge badge-success"><?= esc($plan['status']) ?></span></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </div>
  </div>

  <div class="card">
    <div class="card-header">
      <h3>Pesanan Penjualan Terbaru</h3>
      <a href="<?= base_url('petani/pesanan') ?>" class="btn btn-outline btn-sm">Kelola Pesanan</a>
    </div>
    <div class="card-body">
      <?php if (empty($recentSales)): ?>
        <p style="color: var(--slate-500); font-size: 0.875rem;">Belum ada pesanan penjualan masuk.</p>
      <?php else: ?>
        <div class="table-responsive">
          <table class="data-table">
            <thead>
              <tr>
                <th>No. Pesanan</th>
                <th>Buyer</th>
                <th>Total</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($recentSales as $sale): ?>
                <tr>
                  <td><strong><?= esc($sale['order_number']) ?></strong></td>
                  <td><?= esc($sale['buyer_name']) ?></td>
                  <td>Rp <?= number_format((float) $sale['total_amount'], 0, ',', '.') ?></td>
                  <td><span class="badge badge-primary"><?= esc(str_replace('_', ' ', $sale['status'])) ?></span></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
