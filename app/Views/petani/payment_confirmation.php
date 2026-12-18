<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="mx-auto" style="max-width: 760px;">
  <div class="card border-success shadow-sm">
    <div class="card-body p-4 p-md-5">
      <div class="text-center mb-4">
        <div class="rounded-circle bg-success-subtle text-success d-inline-flex align-items-center justify-content-center mb-2" style="width: 56px; height: 56px; font-size: 1.75rem;">
          <i class="bi bi-check-lg"></i>
        </div>
        <h2 class="h4 fw-bold text-primary mb-1">Pembayaran Berhasil!</h2>
        <p class="small text-secondary mb-0">Terima kasih, pesanan Anda sedang diteruskan ke supplier untuk diproses.</p>
      </div>

      <div class="row g-3 bg-light border rounded-3 p-3 mb-4 small">
        <div class="col-sm-6">
          <span class="text-secondary d-block">Nomor Pesanan:</span>
          <strong><?= esc($order['order_number']) ?></strong>
        </div>
        <div class="col-sm-6">
          <span class="text-secondary d-block">Waktu Pemesanan:</span>
          <strong><?= esc($order['created_at']) ?></strong>
        </div>
        <div class="col-sm-6">
          <span class="text-secondary d-block">Metode Pengiriman:</span>
          <strong><?= $order['shipping_method'] === 'pickup' ? 'Pick Up (Ambil Sendiri)' : esc($order['courier_name'] . ' - ' . $order['courier_service']) ?></strong>
        </div>
        <div class="col-sm-6">
          <span class="text-secondary d-block">Metode Pembayaran:</span>
          <strong><?= $order['payment_method'] === 'qris' ? 'QRIS' : 'Transfer Bank' ?></strong>
        </div>
        <div class="col-sm-6">
          <span class="text-secondary d-block">Status Pembayaran:</span>
          <strong class="text-primary"><?= esc(strtoupper(str_replace('_', ' ', $order['payment_status']))) ?></strong>
        </div>
        <div class="col-sm-6">
          <span class="text-secondary d-block">Status Pesanan:</span>
          <strong><?= esc(strtoupper(str_replace('_', ' ', $order['status']))) ?></strong>
        </div>
      </div>

      <h4 class="h6 fw-bold mb-2">Produk yang Dibeli</h4>
      <div class="table-responsive mb-3">
        <table class="table table-sm align-middle mb-0">
          <thead class="table-light">
            <tr>
              <th>Produk</th>
              <th>Qty</th>
              <th class="text-end">Subtotal</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($items as $item): ?>
              <tr>
                <td><?= esc($item['product_name']) ?></td>
                <td><?= rtrim(rtrim(number_format((float) $item['quantity'], 2, '.', ''), '0'), '.') ?> <?= esc($item['unit']) ?></td>
                <td class="text-end">Rp <?= number_format((float) $item['subtotal'], 0, ',', '.') ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

      <div class="d-flex justify-content-between align-items-center border-top pt-3 mb-4">
        <strong>Total Pembayaran</strong>
        <strong class="fs-5 text-primary">Rp <?= number_format((float) ($tx['total_payable'] ?? $order['total_amount']), 0, ',', '.') ?></strong>
      </div>

      <div class="d-flex gap-2 justify-content-center flex-wrap">
        <a href="<?= base_url('petani/pesanan/detail/' . $order['id']) ?>" class="btn btn-primary">Lihat Detail Pesanan</a>
        <a href="<?= base_url('petani/pesanan') ?>" class="btn btn-outline-secondary">Ke Halaman Pesanan &amp; Transaksi</a>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
