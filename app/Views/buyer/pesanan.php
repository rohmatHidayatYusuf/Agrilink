<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="card">
  <div class="card-header" style="display:flex;justify-content:space-between;align-items:center;">
    <h3>Riwayat Pesanan Hasil Tani</h3>
    <a href="<?= base_url('buyer/katalog') ?>" class="btn btn-primary btn-sm" style="background:#15803d;border-color:#15803d;">+ Belanja Hasil Tani</a>
  </div>
  <div class="card-body">
    <?php if (session()->getFlashdata('success')): ?>
      <div class="alert alert-success mb-3"><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
      <div class="alert alert-danger mb-3"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <?php if (empty($orders)): ?>
      <p style="color: var(--slate-500);">Belum ada pesanan.</p>
    <?php else: ?>
      <div class="table-responsive">
        <table class="data-table">
          <thead>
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
                  'dibayar' => 'badge-success',
                  'ditolak', 'kedaluwarsa' => 'badge-danger',
                  default => 'badge-warning',
                };
              ?>
              <tr>
                <td><strong><?= esc($order['order_number']) ?></strong></td>
                <td><?= esc(date('d M Y H:i', strtotime($order['created_at']))) ?></td>
                <td><?= esc($order['seller_name']) ?></td>
                <td>Rp <?= number_format((float) $order['total_amount'], 0, ',', '.') ?></td>
                <td><span class="badge <?= $payBadge ?>"><?= esc(str_replace('_', ' ', $payStatus)) ?></span></td>
                <td><span class="badge badge-primary"><?= esc(str_replace('_', ' ', $order['status'])) ?></span></td>
                <td style="display:flex;gap:6px;flex-wrap:wrap;">
                  <a href="<?= base_url('buyer/pesanan/' . $order['id']) ?>" class="btn btn-secondary btn-sm">Detail</a>
                  <?php if ($payStatus === 'menunggu_pembayaran' && $order['status'] !== 'dibatalkan'): ?>
                    <a href="<?= base_url('buyer/payment/' . $order['id']) ?>" class="btn btn-primary btn-sm" style="background:#1d4ed8;border-color:#1d4ed8;">Bayar Sekarang</a>
                  <?php endif; ?>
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
