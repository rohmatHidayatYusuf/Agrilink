<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="mx-auto" style="max-width: 760px;">
  <div class="card border shadow-sm">
    <div class="card-body p-4 p-md-5 text-center">
      <div class="rounded-circle bg-success-subtle text-success d-inline-flex align-items-center justify-content-center mb-3" style="width: 64px; height: 64px; font-size: 1.75rem;">
        <i class="bi bi-check-lg"></i>
      </div>
      <h2 class="h4 fw-bold text-dark mb-1">Konfirmasi Pembayaran</h2>
      <p class="small text-secondary mb-4">
        Nomor Pesanan: <strong class="text-dark"><?= esc($order['order_number']) ?></strong>
      </p>

      <div class="text-start bg-light border rounded-3 p-3 mb-4 d-flex flex-column gap-2 small">
        <div class="d-flex justify-content-between">
          <span class="text-secondary">Petani Penjual</span>
          <strong><?= esc($order['seller_name']) ?></strong>
        </div>
        <div class="d-flex justify-content-between">
          <span class="text-secondary">Metode Pembayaran</span>
          <strong><?= esc(strtoupper($order['payment_type'] ?: $order['payment_method'] ?: 'MIDTRANS')) ?></strong>
        </div>
        <div class="d-flex justify-content-between">
          <span class="text-secondary">Status Pembayaran</span>
          <span class="badge text-bg-success"><?= esc(strtoupper(str_replace('_', ' ', $order['payment_status']))) ?></span>
        </div>
        <div class="d-flex justify-content-between">
          <span class="text-secondary">Status Pesanan</span>
          <span class="badge text-bg-primary"><?= esc(strtoupper(str_replace('_', ' ', $order['status']))) ?></span>
        </div>
        <div class="d-flex justify-content-between">
          <span class="text-secondary">Tanggal Transaksi</span>
          <strong><?= esc($order['paid_at'] ?: $order['created_at']) ?></strong>
        </div>
        <div class="d-flex justify-content-between border-top pt-2 mt-1 fs-6">
          <span class="fw-bold text-dark">Total Pembayaran</span>
          <strong class="text-primary">Rp <?= number_format((float) $order['total_amount'], 0, ',', '.') ?></strong>
        </div>
      </div>

      <?php if (! empty($items)): ?>
        <div class="text-start mb-4">
          <div class="small fw-bold text-dark mb-2">Produk yang Dibeli:</div>
          <?php foreach ($items as $it): ?>
            <div class="d-flex justify-content-between small py-2 border-bottom">
              <span><?= esc($it['title']) ?> (<?= number_format((float) $it['quantity'], 2, ',', '.') ?> <?= esc($it['unit']) ?>)</span>
              <strong>Rp <?= number_format((float) $it['subtotal'], 0, ',', '.') ?></strong>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <div class="d-flex justify-content-center gap-2 flex-wrap">
        <a href="<?= base_url('buyer/katalog') ?>" class="btn btn-outline-secondary">Kembali ke Katalog</a>
        <a href="<?= base_url('buyer/pesanan/' . $order['id']) ?>" class="btn btn-primary">Lihat Detail Pesanan</a>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
