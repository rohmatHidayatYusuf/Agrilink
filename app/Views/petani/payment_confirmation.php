<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container-fluid" style="max-width: 760px; margin: 0 auto;">
  <div class="card" style="border-radius:12px;border:1px solid #bbf7d0;padding:28px;background:#fff;">
    <div style="text-align:center;margin-bottom:24px;">
      <div style="width:56px;height:56px;border-radius:999px;background:#dcfce7;color:#15803d;display:inline-flex;align-items:center;justify-content:center;font-size:28px;font-weight:700;margin-bottom:10px;">✓</div>
      <h2 style="margin:0;color:#15803d;">Pembayaran Berhasil!</h2>
      <p style="color:#4b5563;margin:6px 0 0;">Terima kasih, pesanan Anda sedang diteruskan ke supplier untuk diproses.</p>
    </div>

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;background:#f9fafb;padding:16px;border-radius:10px;margin-bottom:20px;font-size:14px;">
      <div><span style="color:#6b7280;">Nomor Pesanan:</span><br><strong><?= esc($order['order_number']) ?></strong></div>
      <div><span style="color:#6b7280;">Waktu Pemesanan:</span><br><strong><?= esc($order['created_at']) ?></strong></div>
      <div><span style="color:#6b7280;">Metode Pengiriman:</span><br><strong><?= $order['shipping_method'] === 'pickup' ? 'Pick Up (Ambil Sendiri)' : esc($order['courier_name'] . ' - ' . $order['courier_service']) ?></strong></div>
      <div><span style="color:#6b7280;">Metode Pembayaran:</span><br><strong><?= $order['payment_method'] === 'qris' ? 'QRIS' : 'Transfer Bank' ?></strong></div>
      <div><span style="color:#6b7280;">Status Pembayaran:</span><br><strong style="color:#15803d;"><?= esc(strtoupper(str_replace('_', ' ', $order['payment_status']))) ?></strong></div>
      <div><span style="color:#6b7280;">Status Pesanan:</span><br><strong><?= esc(strtoupper(str_replace('_', ' ', $order['status']))) ?></strong></div>
    </div>

    <h4 style="margin:0 0 10px;font-size:16px;">Produk yang Dibeli</h4>
    <table class="table" style="width:100%;font-size:14px;margin-bottom:16px;">
      <thead>
        <tr>
          <th>Produk</th>
          <th>Qty</th>
          <th style="text-align:right;">Subtotal</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($items as $item): ?>
          <tr>
            <td><?= esc($item['product_name']) ?></td>
            <td><?= rtrim(rtrim(number_format((float) $item['quantity'], 2, '.', ''), '0'), '.') ?> <?= esc($item['unit']) ?></td>
            <td style="text-align:right;">Rp <?= number_format((float) $item['subtotal'], 0, ',', '.') ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

    <div style="display:flex;justify-content:space-between;align-items:center;border-top:1px solid #e5e7eb;padding-top:14px;margin-bottom:20px;">
      <strong>Total Pembayaran</strong>
      <strong style="font-size:20px;color:#15803d;">Rp <?= number_format((float) ($tx['total_payable'] ?? $order['total_amount']), 0, ',', '.') ?></strong>
    </div>

    <div style="display:flex;gap:12px;justify-content:center;">
      <a href="<?= base_url('petani/pesanan/detail/' . $order['id']) ?>" class="btn btn-primary" style="background:#15803d;border-color:#15803d;">Lihat Detail Pesanan</a>
      <a href="<?= base_url('petani/pesanan') ?>" class="btn btn-secondary">Ke Halaman Pesanan & Transaksi</a>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
