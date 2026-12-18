<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="mx-auto" style="max-width: 920px;">
  <div class="mb-3">
    <a href="<?= base_url('buyer/pesanan') ?>" class="btn btn-outline-secondary btn-sm">
      <i class="bi bi-arrow-left me-1"></i> Kembali ke Riwayat Pesanan
    </a>
  </div>

  <div class="card border shadow-sm">
    <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-start gap-2 py-3">
      <div>
        <h3 class="h5 fw-bold mb-1">Pesanan <?= esc($order['order_number']) ?></h3>
        <div class="small text-secondary">
          Tanggal: <?= esc(date('d M Y H:i', strtotime($order['created_at']))) ?> &bull;
          Petani: <strong class="text-dark"><?= esc($order['seller_name']) ?></strong>
        </div>
      </div>
      <div class="d-flex gap-2 flex-wrap">
        <span class="badge text-bg-primary">Pesanan: <?= esc(strtoupper(str_replace('_', ' ', $order['status']))) ?></span>
        <span class="badge text-bg-success">Bayar: <?= esc(strtoupper(str_replace('_', ' ', $order['payment_status'] ?? 'menunggu_pembayaran'))) ?></span>
      </div>
    </div>

    <div class="card-body">
      <div class="row g-3 mb-4">
        <div class="col-md-6">
          <div class="p-3 rounded-3 bg-light border h-100 small">
            <div class="fw-bold text-dark mb-2">Informasi Pengiriman</div>
            <div>Penerima: <strong><?= esc($order['recipient_name'] ?: '-') ?></strong></div>
            <div>Telepon: <?= esc($order['recipient_phone'] ?: '-') ?></div>
            <div>Metode: <?= esc(strtoupper($order['delivery_method'] ?? 'delivery')) ?></div>
            <div>Alamat: <?= esc($order['delivery_address']) ?></div>
            <?php if (! empty($order['notes'])): ?>
              <div>Catatan: <?= esc($order['notes']) ?></div>
            <?php endif; ?>
          </div>
        </div>
        <div class="col-md-6">
          <div class="p-3 rounded-3 bg-success-subtle border border-success-subtle h-100 small">
            <div class="fw-bold text-success-emphasis mb-2">Ringkasan Pembayaran</div>
            <div>Subtotal: Rp <?= number_format((float) $order['subtotal'], 0, ',', '.') ?></div>
            <div>Ongkos Kirim: Rp <?= number_format((float) $order['shipping_cost'], 0, ',', '.') ?></div>
            <div class="fs-5 fw-bold text-primary mt-2">
              Total: Rp <?= number_format((float) $order['total_amount'], 0, ',', '.') ?>
            </div>
            <?php if (! empty($order['payment_type'])): ?>
              <div class="text-success-emphasis mt-1" style="font-size: 0.78rem;">Channel: <?= esc(strtoupper($order['payment_type'])) ?></div>
            <?php endif; ?>
          </div>
        </div>
      </div>

      <h4 class="h6 fw-bold mb-2">Daftar Produk</h4>
      <div class="table-responsive mb-4">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-light">
            <tr>
              <th>Produk</th>
              <th>Harga Satuan</th>
              <th>Jumlah</th>
              <th>Subtotal</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($items as $it): ?>
              <tr>
                <td><?= esc($it['title']) ?></td>
                <td>Rp <?= number_format((float) $it['unit_price'], 0, ',', '.') ?> / <?= esc($it['unit']) ?></td>
                <td><?= number_format((float) $it['quantity'], 2, ',', '.') ?> <?= esc($it['unit']) ?></td>
                <td><strong>Rp <?= number_format((float) $it['subtotal'], 0, ',', '.') ?></strong></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

      <div class="d-flex justify-content-end gap-2 flex-wrap">
        <?php if (($order['payment_status'] ?? 'menunggu_pembayaran') === 'menunggu_pembayaran' && $order['status'] !== 'dibatalkan'): ?>
          <a href="<?= base_url('buyer/payment/' . $order['id']) ?>" class="btn btn-primary">Lanjutkan Pembayaran</a>
        <?php endif; ?>
        <?php if ($order['status'] === 'dikirim'): ?>
          <form action="<?= base_url('buyer/pesanan/' . $order['id'] . '/complete') ?>" method="post">
            <?= csrf_field() ?>
            <button type="submit" class="btn btn-success">Pesanan Diterima / Selesai</button>
          </form>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
