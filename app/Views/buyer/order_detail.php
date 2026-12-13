<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container-fluid" style="max-width: 920px; margin: 0 auto;">
  <div style="margin-bottom:14px;">
    <a href="<?= base_url('buyer/pesanan') ?>" class="btn btn-secondary">&larr; Kembali ke Riwayat Pesanan</a>
  </div>

  <?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success mb-3"><?= esc(session()->getFlashdata('success')) ?></div>
  <?php endif; ?>
  <?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger mb-3"><?= esc(session()->getFlashdata('error')) ?></div>
  <?php endif; ?>

  <div class="card" style="border-radius:12px;border:1px solid #e5e7eb;padding:24px;background:#fff;margin-bottom:20px;">
    <div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:12px;border-bottom:1px solid #f3f4f6;padding-bottom:14px;margin-bottom:16px;">
      <div>
        <h3 style="margin:0;font-size:20px;color:#111827;">Pesanan <?= esc($order['order_number']) ?></h3>
        <div style="font-size:13px;color:#6b7280;">Tanggal: <?= esc(date('d M Y H:i', strtotime($order['created_at']))) ?> &bull; Petani: <strong><?= esc($order['seller_name']) ?></strong></div>
      </div>
      <div style="display:flex;gap:8px;flex-wrap:wrap;">
        <span class="badge badge-primary">Pesanan: <?= esc(strtoupper(str_replace('_', ' ', $order['status']))) ?></span>
        <span class="badge badge-success">Bayar: <?= esc(strtoupper(str_replace('_', ' ', $order['payment_status'] ?? 'menunggu_pembayaran'))) ?></span>
      </div>
    </div>

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:18px;font-size:14px;">
      <div style="background:#f9fafb;border-radius:8px;padding:12px;">
        <div style="font-weight:700;color:#374151;margin-bottom:6px;">Informasi Pengiriman</div>
        <div>Penerima: <strong><?= esc($order['recipient_name'] ?: '-') ?></strong></div>
        <div>Telepon: <?= esc($order['recipient_phone'] ?: '-') ?></div>
        <div>Metode: <?= esc(strtoupper($order['delivery_method'] ?? 'delivery')) ?></div>
        <div>Alamat: <?= esc($order['delivery_address']) ?></div>
        <?php if (! empty($order['notes'])): ?>
          <div>Catatan: <?= esc($order['notes']) ?></div>
        <?php endif; ?>
      </div>
      <div style="background:#f0fdf4;border-radius:8px;padding:12px;">
        <div style="font-weight:700;color:#166534;margin-bottom:6px;">Ringkasan Pembayaran</div>
        <div>Subtotal: Rp <?= number_format((float) $order['subtotal'], 0, ',', '.') ?></div>
        <div>Ongkos Kirim: Rp <?= number_format((float) $order['shipping_cost'], 0, ',', '.') ?></div>
        <div style="font-size:18px;font-weight:800;color:#15803d;margin-top:6px;">
          Total: Rp <?= number_format((float) $order['total_amount'], 0, ',', '.') ?>
        </div>
        <?php if (! empty($order['payment_type'])): ?>
          <div style="font-size:12px;color:#166534;margin-top:4px;">Channel: <?= esc(strtoupper($order['payment_type'])) ?></div>
        <?php endif; ?>
      </div>
    </div>

    <h4 style="margin:0 0 10px;font-size:16px;">Daftar Produk</h4>
    <div class="table-responsive" style="margin-bottom:18px;">
      <table class="data-table">
        <thead>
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

    <div style="display:flex;justify-content:flex-end;gap:10px;flex-wrap:wrap;">
      <?php if (($order['payment_status'] ?? 'menunggu_pembayaran') === 'menunggu_pembayaran' && $order['status'] !== 'dibatalkan'): ?>
        <a href="<?= base_url('buyer/payment/' . $order['id']) ?>" class="btn btn-primary" style="background:#1d4ed8;border-color:#1d4ed8;">Lanjutkan Pembayaran</a>
      <?php endif; ?>
      <?php if ($order['status'] === 'dikirim'): ?>
        <form action="<?= base_url('buyer/pesanan/' . $order['id'] . '/complete') ?>" method="post">
          <?= csrf_field() ?>
          <button type="submit" class="btn btn-primary" style="background:#15803d;border-color:#15803d;">Pesanan Diterima / Selesai</button>
        </form>
      <?php endif; ?>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
