<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row g-3 mb-4">
  <div class="col-sm-6 col-xl-3">
    <div class="metric-card">
      <div class="d-flex justify-content-between align-items-center">
        <span class="metric-label">Total Lahan Aktif</span>
        <span class="metric-icon-wrap bg-success-subtle text-success"><i class="bi bi-map"></i></span>
      </div>
      <div class="metric-value"><?= esc($totalFarms) ?></div>
      <div class="metric-sub">Profil lahan terdaftar</div>
    </div>
  </div>

  <div class="col-sm-6 col-xl-3">
    <div class="metric-card">
      <div class="d-flex justify-content-between align-items-center">
        <span class="metric-label">Rencana Tanam Aktif</span>
        <span class="metric-icon-wrap bg-info-subtle text-info"><i class="bi bi-calendar-event"></i></span>
      </div>
      <div class="metric-value"><?= esc($activePlans) ?></div>
      <div class="metric-sub">Sedang berjalan</div>
    </div>
  </div>

  <div class="col-sm-6 col-xl-3">
    <div class="metric-card">
      <div class="d-flex justify-content-between align-items-center">
        <span class="metric-label">Total Hasil Panen</span>
        <span class="metric-icon-wrap bg-primary-subtle text-primary"><i class="bi bi-clipboard2-data"></i></span>
      </div>
      <div class="metric-value"><?= number_format((float) $totalHarvest, 0, ',', '.') ?> <span class="fs-6 fw-normal text-secondary">kg</span></div>
      <div class="metric-sub">Akumulasi produksi</div>
    </div>
  </div>

  <div class="col-sm-6 col-xl-3">
    <div class="metric-card">
      <div class="d-flex justify-content-between align-items-center">
        <span class="metric-label">Penawaran Aktif</span>
        <span class="metric-icon-wrap bg-warning-subtle text-warning"><i class="bi bi-shop"></i></span>
      </div>
      <div class="metric-value"><?= esc($activeListings) ?></div>
      <div class="metric-sub">Tampil di Pasar Hasil Tani</div>
    </div>
  </div>
</div>

<div class="row g-4">
  <div class="col-lg-6">
    <div class="card border shadow-sm h-100">
      <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <h3 class="h6 fw-bold mb-0">Rencana Penanaman Terbaru</h3>
        <a href="<?= base_url('petani/lahan') ?>" class="btn btn-outline-primary btn-sm">Lihat Semua</a>
      </div>
      <div class="card-body p-0">
        <?php if (empty($recentPlans)): ?>
          <p class="text-secondary small p-4 mb-0">Belum ada rencana penanaman.</p>
        <?php else: ?>
          <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
              <thead class="table-light">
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
                    <td><span class="badge text-bg-success"><?= esc($plan['status']) ?></span></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <div class="col-lg-6">
    <div class="card border shadow-sm h-100">
      <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <h3 class="h6 fw-bold mb-0">Pesanan Penjualan Terbaru</h3>
        <a href="<?= base_url('petani/pesanan') ?>" class="btn btn-outline-primary btn-sm">Kelola Pesanan</a>
      </div>
      <div class="card-body p-0">
        <?php if (empty($recentSales)): ?>
          <p class="text-secondary small p-4 mb-0">Belum ada pesanan penjualan masuk.</p>
        <?php else: ?>
          <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
              <thead class="table-light">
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
                    <td><span class="badge text-bg-primary"><?= esc(str_replace('_', ' ', $sale['status'])) ?></span></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
