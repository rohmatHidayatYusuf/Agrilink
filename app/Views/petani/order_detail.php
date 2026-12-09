<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container-fluid" style="max-width: 960px; margin: 0 auto;">
  <div style="margin-bottom:14px;">
    <a href="<?= base_url('petani/pesanan') ?>" class="btn btn-secondary">&larr; Kembali ke Pesanan & Transaksi</a>
  </div>

  <div class="card" style="border-radius:12px;border:1px solid #e5e7eb;padding:24px;background:#fff;margin-bottom:20px;">
    <div style="display:flex;justify-content:space-between;align-items:center;border-bottom:1px solid #f3f4f6;padding-bottom:14px;margin-bottom:16px;">
      <div>
        <h3 style="margin:0;"><?= esc($order['order_number']) ?></h3>
        <div style="font-size:13px;color:#6b7280;">Tanggal: <?= esc($order['created_at']) ?> | Supplier: <strong><?= esc($order['supplier_name']) ?></strong></div>
      </div>
      <div style="text-align:right;">
        <div style="font-size:12px;color:#6b7280;">Status Pembayaran: <strong><?= esc(strtoupper(str_replace('_', ' ', $order['payment_status']))) ?></strong></div>
        <div style="font-size:12px;color:#6b7280;">Status Pesanan: <strong><?= esc(strtoupper(str_replace('_', ' ', $order['status']))) ?></strong></div>
      </div>
    </div>

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:20px;font-size:14px;">
      <div style="background:#f9fafb;padding:14px;border-radius:8px;">
        <strong>Informasi Pengiriman</strong>
        <div style="margin-top:6px;">Metode: <?= $order['shipping_method'] === 'pickup' ? 'Pick Up (Ambil Sendiri)' : esc($order['courier_name'] . ' - ' . $order['courier_service']) ?></div>
        <?php if ($order['shipping_method'] === 'pickup'): ?>
          <div>Lokasi Supplier: <?= esc($order['supplier_address'] ?? '-') ?> (Telp: <?= esc($order['supplier_phone'] ?? '-') ?>)</div>
          <div>Jadwal: <?= esc($order['pickup_schedule'] ?? 'Senin - Sabtu, 08:00 - 16:00 WIB') ?></div>
          <div>Instruksi: <?= esc($order['pickup_notes'] ?? 'Tunjukkan nomor pesanan saat pengambilan.') ?></div>
        <?php else: ?>
          <div>Penerima: <?= esc($order['recipient_name'] ?? '-') ?> (<?= esc($order['recipient_phone'] ?? '-') ?>)</div>
          <div>Alamat: <?= esc($order['shipping_address']) ?></div>
          <?php if (! empty($order['tracking_number'])): ?>
            <div>No. Resi: <strong style="font-family:monospace;color:#15803d;"><?= esc($order['tracking_number']) ?></strong></div>
          <?php endif; ?>
          <?php if (! empty($order['shipped_at'])): ?>
            <div>Tanggal Kirim: <?= esc($order['shipped_at']) ?></div>
          <?php endif; ?>
        <?php endif; ?>
      </div>
      <div style="background:#f9fafb;padding:14px;border-radius:8px;">
        <strong>Informasi Pembayaran</strong>
        <div style="margin-top:6px;">Metode: <?= $order['payment_method'] === 'qris' ? 'QRIS' : 'Transfer Bank' ?></div>
        <div>Subtotal: Rp <?= number_format((float) $order['subtotal'], 0, ',', '.') ?></div>
        <div>Ongkir: Rp <?= number_format((float) $order['shipping_cost'], 0, ',', '.') ?></div>
        <div><strong>Total: Rp <?= number_format((float) ($tx['total_payable'] ?? $order['total_amount']), 0, ',', '.') ?></strong></div>
      </div>
    </div>

    <!-- Progress Tracker -->
    <?php
      $isPaid = ($order['payment_status'] ?? '') === 'dibayar';
      $isPickup = ($order['shipping_method'] ?? 'courier') === 'pickup';
      $steps = [
        ['key' => 'bayar', 'label' => 'Pembayaran', 'done' => $isPaid],
        ['key' => 'menunggu_konfirmasi', 'label' => 'Konfirmasi Supplier', 'done' => $isPaid && in_array($order['status'], ['dikonfirmasi', 'diproses', 'dikemas', 'siap_diambil', 'dalam_pengiriman', 'selesai'], true)],
        ['key' => 'diproses', 'label' => 'Diproses', 'done' => in_array($order['status'], ['diproses', 'dikemas', 'siap_diambil', 'dalam_pengiriman', 'selesai'], true)],
        ['key' => 'dikemas', 'label' => 'Dikemas', 'done' => in_array($order['status'], ['dikemas', 'siap_diambil', 'dalam_pengiriman', 'selesai'], true)],
        ['key' => 'kirim', 'label' => $isPickup ? 'Siap Diambil' : 'Dalam Pengiriman', 'done' => in_array($order['status'], ['siap_diambil', 'dalam_pengiriman', 'selesai'], true)],
        ['key' => 'selesai', 'label' => 'Selesai', 'done' => $order['status'] === 'selesai'],
      ];
    ?>
    <?php if ($order['status'] !== 'dibatalkan'): ?>
      <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;margin-bottom:20px;overflow-x:auto;padding:12px;background:#f0fdf4;border-radius:10px;border:1px solid #bbf7d0;">
        <?php foreach ($steps as $idx => $st): ?>
          <div style="flex:1;min-width:100px;text-align:center;">
            <div style="width:28px;height:28px;border-radius:999px;margin:0 auto 6px;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:700;background:<?= $st['done'] ? '#15803d' : '#d1d5db' ?>;color:#fff;">
              <?= $st['done'] ? '✓' : ($idx + 1) ?>
            </div>
            <div style="font-size:12px;font-weight:<?= $st['done'] ? '700' : '500' ?>;color:<?= $st['done'] ? '#15803d' : '#6b7280' ?>;"><?= esc($st['label']) ?></div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <h4 style="margin:0 0 10px;font-size:16px;">Daftar Produk</h4>
    <table class="table" style="width:100%;font-size:14px;margin-bottom:20px;">
      <thead>
        <tr>
          <th>Produk</th>
          <th>Harga Satuan</th>
          <th>Jumlah</th>
          <th style="text-align:right;">Subtotal</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($items as $item): ?>
          <tr>
            <td><?= esc($item['product_name']) ?></td>
            <td>Rp <?= number_format((float) $item['unit_price'], 0, ',', '.') ?></td>
            <td><?= rtrim(rtrim(number_format((float) $item['quantity'], 2, '.', ''), '0'), '.') ?> <?= esc($item['unit']) ?></td>
            <td style="text-align:right;">Rp <?= number_format((float) $item['subtotal'], 0, ',', '.') ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

    <?php if (! empty($histories)): ?>
      <h4 style="margin:0 0 10px;font-size:16px;">Riwayat Status</h4>
      <ul style="list-style:none;padding:0;margin:0;font-size:13px;">
        <?php foreach ($histories as $h): ?>
          <li style="padding:8px 0;border-bottom:1px dashed #e5e7eb;">
            <strong><?= esc(strtoupper(str_replace('_', ' ', $h['new_status']))) ?></strong>
            — <?= esc($h['notes']) ?>
            <span style="color:#6b7280;">(<?= esc($h['created_at'] ?? '') ?>)</span>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
  </div>
</div>
<?= $this->endSection() ?>
