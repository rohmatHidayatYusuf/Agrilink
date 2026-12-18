<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="card border shadow-sm">
  <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
    <h3 class="h6 fw-bold mb-0">Riwayat Pesanan Hasil Tani</h3>
    <a href="<?= base_url('buyer/katalog') ?>" class="btn btn-primary btn-sm">
      <i class="bi bi-plus-lg me-1"></i> Belanja Hasil Tani
    </a>
  </div>
  <div class="card-body p-0">
    <?php if (empty($orders)): ?>
      <p class="text-secondary small p-4 mb-0">Belum ada pesanan.</p>
    <?php else: ?>
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-light">
            <tr>
              <th>No. Pesanan</th>
              <th>Tanggal</th>
              <th>Petani Penjual</th>
              <th>Total</th>
              <th>Status Pembayaran</th>
              <th>Status Pesanan</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($orders as $order): ?>
              <?php
                $payStatus = $order['payment_status'] ?? 'menunggu_pembayaran';
                $payBadge = match ($payStatus) {
                  'dibayar' => 'text-bg-success',
                  'ditolak', 'kedaluwarsa' => 'text-bg-danger',
                  default => 'text-bg-warning',
                };
              ?>
              <tr>
                <td><strong><?= esc($order['order_number']) ?></strong></td>
                <td class="small text-secondary"><?= esc(date('d M Y H:i', strtotime($order['created_at']))) ?></td>
                <td><?= esc($order['seller_name']) ?></td>
                <td>Rp <?= number_format((float) $order['total_amount'], 0, ',', '.') ?></td>
                <td><span class="badge <?= $payBadge ?>"><?= esc(str_replace('_', ' ', $payStatus)) ?></span></td>
                <td><span class="badge text-bg-primary"><?= esc(str_replace('_', ' ', $order['status'])) ?></span></td>
                <td>
                  <div class="d-flex gap-1 flex-wrap">
                    <a href="<?= base_url('buyer/pesanan/' . $order['id']) ?>" class="btn btn-outline-secondary btn-sm">Detail</a>
                    <?php if ($payStatus === 'menunggu_pembayaran' && $order['status'] !== 'dibatalkan'): ?>
                      <a href="<?= base_url('buyer/payment/' . $order['id']) ?>" class="btn btn-primary btn-sm">Bayar Sekarang</a>
                    <?php endif; ?>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</div>
<?= $this->endSection() ?>
