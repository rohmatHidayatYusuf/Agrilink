<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div style="margin-bottom:14px;">
  <a href="<?= base_url('admin/transaksi') ?>" class="btn btn-secondary">&larr; Kembali ke Daftar Transaksi</a>
</div>

<div style="display:grid;grid-template-columns:1fr 380px;gap:20px;align-items:start;">
  <div class="card" style="padding:20px;">
    <h3 style="margin:0 0 12px;">Pesanan <?= esc($order['order_number']) ?></h3>
    <div style="font-size:14px;color:#4b5563;margin-bottom:16px;">
      Petani: <strong><?= esc($order['buyer_name']) ?></strong> | Supplier: <strong><?= esc($order['supplier_name']) ?></strong><br>
      Metode Pengiriman: <strong><?= $order['shipping_method'] === 'pickup' ? 'Pick Up' : esc($order['courier_name'] . ' - ' . $order['courier_service']) ?></strong><br>
      Alamat: <?= esc($order['shipping_address']) ?>
    </div>

    <h4>Item Pesanan</h4>
    <table class="data-table" style="margin-bottom:16px;">
      <thead>
        <tr><th>Produk</th><th>Harga</th><th>Qty</th><th>Subtotal</th></tr>
      </thead>
      <tbody>
        <?php foreach ($items as $item): ?>
          <tr>
            <td><?= esc($item['product_name']) ?></td>
            <td>Rp <?= number_format((float) $item['unit_price'], 0, ',', '.') ?></td>
            <td><?= rtrim(rtrim(number_format((float) $item['quantity'], 2, '.', ''), '0'), '.') ?> <?= esc($item['unit']) ?></td>
            <td>Rp <?= number_format((float) $item['subtotal'], 0, ',', '.') ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

    <div style="text-align:right;font-size:16px;">
      <strong>Total Tagihan: Rp <?= number_format((float) ($tx['total_payable'] ?? $order['total_amount']), 0, ',', '.') ?></strong>
    </div>
  </div>

  <div style="display:flex;flex-direction:column;gap:16px;">
    <div class="card" style="padding:20px;">
      <h4 style="margin:0 0 10px;">Verifikasi Pembayaran</h4>
      <div style="font-size:13px;margin-bottom:10px;">
        Metode: <strong><?= strtoupper($order['payment_method'] ?? 'bank_transfer') ?></strong><br>
        Status: <strong><?= esc(strtoupper(str_replace('_', ' ', $order['payment_status'] ?? 'menunggu_pembayaran'))) ?></strong>
      </div>

      <?php if ($order['payment_method'] === 'qris'): ?>
        <div style="background:#f9fafb;padding:10px;border-radius:8px;font-size:13px;color:#4b5563;">
          Pembayaran QRIS diverifikasi otomatis oleh webhook payment gateway. Admin tidak dapat mengubah status pembayaran QRIS secara manual.
        </div>
      <?php elseif (! empty($proofs)): $latest = $proofs[0]; ?>
        <div style="border:1px solid #e5e7eb;padding:10px;border-radius:8px;margin-bottom:12px;font-size:13px;">
          <div>Pengirim: <strong><?= esc($latest['sender_name']) ?></strong> (<?= esc($latest['bank_origin']) ?>)</div>
          <div>Nominal: <strong>Rp <?= number_format((float) $latest['transfer_amount'], 0, ',', '.') ?></strong></div>
          <div style="margin-top:8px;">
            <a href="<?= base_url($latest['file_path']) ?>" target="_blank" class="btn btn-outline btn-sm">Lihat Bukti Transfer</a>
          </div>
        </div>

        <?php if ($latest['verification_status'] === 'pending'): ?>
          <form action="<?= base_url('admin/transaksi/' . $order['id'] . '/verify') ?>" method="post" style="margin-bottom:10px;">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="approve">
            <button type="submit" class="btn btn-primary w-100" style="background:#15803d;border-color:#15803d;">Setujui Pembayaran</button>
          </form>
          <form action="<?= base_url('admin/transaksi/' . $order['id'] . '/verify') ?>" method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="reject">
            <input type="text" name="rejection_reason" class="form-control mb-2" placeholder="Alasan penolakan..." required>
            <button type="submit" class="btn btn-outline w-100" style="color:#b91c1c;border-color:#fca5a5;">Tolak Pembayaran</button>
          </form>
        <?php endif; ?>
      <?php else: ?>
        <div style="font-size:13px;color:#6b7280;">Belum ada bukti transfer yang diunggah.</div>
      <?php endif; ?>
    </div>

    <div class="card" style="padding:20px;">
      <h4 style="margin:0 0 10px;">Ubah Status Pesanan</h4>
      <form action="<?= base_url('admin/transaksi/' . $order['id'] . '/status') ?>" method="post">
        <?= csrf_field() ?>
        <select name="status" class="form-control mb-2">
          <?php foreach (['menunggu_konfirmasi', 'dikonfirmasi', 'diproses', 'siap_diambil', 'dalam_pengiriman', 'selesai', 'dibatalkan', 'ditolak'] as $st): ?>
            <option value="<?= $st ?>" <?= $order['status'] === $st ? 'selected' : '' ?>><?= ucwords(str_replace('_', ' ', $st)) ?></option>
          <?php endforeach; ?>
        </select>
        <input type="text" name="notes" class="form-control mb-2" placeholder="Catatan perubahan status (opsional)">
        <button type="submit" class="btn btn-outline w-100">Simpan Status</button>
      </form>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
