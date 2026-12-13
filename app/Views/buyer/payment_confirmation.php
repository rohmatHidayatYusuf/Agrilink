<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container-fluid" style="max-width: 760px; margin: 0 auto;">
  <div class="card" style="border-radius:12px;border:1px solid #e5e7eb;padding:28px;background:#fff;text-align:center;">
    <div style="width:64px;height:64px;border-radius:999px;background:#dcfce7;color:#15803d;display:inline-flex;align-items:center;justify-content:center;font-size:28px;font-weight:800;margin-bottom:14px;">
      &#10003;
    </div>
    <h2 style="margin:0 0 6px;font-size:22px;color:#111827;">Konfirmasi Pembayaran</h2>
    <p style="margin:0 0 20px;font-size:14px;color:#4b5563;">
      Nomor Pesanan: <strong><?= esc($order['order_number']) ?></strong>
    </p>

    <div style="text-align:left;background:#f9fafb;border:1px solid #e5e7eb;border-radius:10px;padding:16px;margin-bottom:20px;display:grid;gap:8px;font-size:14px;">
      <div style="display:flex;justify-content:space-between;">
        <span style="color:#6b7280;">Petani Penjual</span>
        <strong><?= esc($order['seller_name']) ?></strong>
      </div>
      <div style="display:flex;justify-content:space-between;">
        <span style="color:#6b7280;">Metode Pembayaran</span>
        <strong><?= esc(strtoupper($order['payment_type'] ?: $order['payment_method'] ?: 'MIDTRANS')) ?></strong>
      </div>
      <div style="display:flex;justify-content:space-between;">
        <span style="color:#6b7280;">Status Pembayaran</span>
        <span class="badge badge-success"><?= esc(strtoupper(str_replace('_', ' ', $order['payment_status']))) ?></span>
      </div>
      <div style="display:flex;justify-content:space-between;">
        <span style="color:#6b7280;">Status Pesanan</span>
        <span class="badge badge-primary"><?= esc(strtoupper(str_replace('_', ' ', $order['status']))) ?></span>
      </div>
      <div style="display:flex;justify-content:space-between;">
        <span style="color:#6b7280;">Tanggal Transaksi</span>
        <strong><?= esc($order['paid_at'] ?: $order['created_at']) ?></strong>
      </div>
      <div style="display:flex;justify-content:space-between;border-top:1px solid #e5e7eb;padding-top:8px;margin-top:4px;font-size:16px;">
        <span style="color:#111827;font-weight:700;">Total Pembayaran</span>
        <strong style="color:#15803d;">Rp <?= number_format((float) $order['total_amount'], 0, ',', '.') ?></strong>
      </div>
    </div>

    <?php if (! empty($items)): ?>
      <div style="text-align:left;margin-bottom:20px;">
        <div style="font-size:13px;font-weight:700;color:#374151;margin-bottom:8px;">Produk yang Dibeli:</div>
        <?php foreach ($items as $it): ?>
          <div style="display:flex;justify-content:space-between;font-size:13px;padding:6px 0;border-bottom:1px solid #f3f4f6;">
            <span><?= esc($it['title']) ?> (<?= number_format((float) $it['quantity'], 2, ',', '.') ?> <?= esc($it['unit']) ?>)</span>
            <strong>Rp <?= number_format((float) $it['subtotal'], 0, ',', '.') ?></strong>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <div style="display:flex;justify-content:center;gap:12px;flex-wrap:wrap;">
      <a href="<?= base_url('buyer/katalog') ?>" class="btn btn-secondary">Kembali ke Katalog</a>
      <a href="<?= base_url('buyer/pesanan/' . $order['id']) ?>" class="btn btn-primary" style="background:#15803d;border-color:#15803d;">Lihat Detail Pesanan</a>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
