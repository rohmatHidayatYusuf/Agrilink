<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="mx-auto" style="max-width: 960px;">
  <div class="mb-3">
    <a href="<?= base_url('petani/pesanan') ?>" class="btn btn-outline-secondary btn-sm">
      <i class="bi bi-arrow-left me-1"></i> Kembali ke Pesanan &amp; Transaksi
    </a>
  </div>

  <div class="card border shadow-sm">
    <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
      <div>
        <h3 class="h5 fw-bold mb-1"><?= esc($order['order_number']) ?></h3>
        <div class="small text-secondary">
          Tanggal: <?= esc($order['created_at']) ?> | Supplier: <strong class="text-dark"><?= esc($order['supplier_name']) ?></strong>
        </div>
      </div>
      <div class="text-sm-end small">
        <div class="text-secondary">Status Pembayaran: <span class="badge text-bg-primary"><?= esc(strtoupper(str_replace('_', ' ', $order['payment_status']))) ?></span></div>
        <div class="text-secondary mt-1">Status Pesanan: <span class="badge text-bg-secondary"><?= esc(strtoupper(str_replace('_', ' ', $order['status']))) ?></span></div>
      </div>
    </div>

    <div class="card-body p-4">
      <div class="row g-3 mb-4">
        <div class="col-md-6">
          <div class="p-3 rounded-3 bg-light border h-100 small">
            <strong class="d-block mb-2">Informasi Pengiriman</strong>
            <div>Metode: <?= $order['shipping_method'] === 'pickup' ? 'Pick Up (Ambil Sendiri)' : esc($order['courier_name'] . ' - ' . $order['courier_service']) ?></div>
            <?php if ($order['shipping_method'] === 'pickup'): ?>
              <div>Lokasi Supplier: <?= esc($order['supplier_address'] ?? '-') ?> (Telp: <?= esc($order['supplier_phone'] ?? '-') ?>)</div>
              <div>Jadwal: <?= esc($order['pickup_schedule'] ?? 'Senin - Sabtu, 08:00 - 16:00 WIB') ?></div>
              <div>Instruksi: <?= esc($order['pickup_notes'] ?? 'Tunjukkan nomor pesanan saat pengambilan.') ?></div>
            <?php else: ?>
              <div>Penerima: <?= esc($order['recipient_name'] ?? '-') ?> (<?= esc($order['recipient_phone'] ?? '-') ?>)</div>
              <div>Alamat: <?= esc($order['shipping_address']) ?></div>
              <?php if (! empty($order['tracking_number'])): ?>
                <div>No. Resi: <strong class="font-monospace text-primary"><?= esc($order['tracking_number']) ?></strong></div>
              <?php endif; ?>
              <?php if (! empty($order['shipped_at'])): ?>
                <div>Tanggal Kirim: <?= esc($order['shipped_at']) ?></div>
              <?php endif; ?>
            <?php endif; ?>
          </div>
        </div>
        <div class="col-md-6">
          <div class="p-3 rounded-3 bg-light border h-100 small">
            <strong class="d-block mb-2">Informasi Pembayaran</strong>
            <div>Metode: <?= $order['payment_method'] === 'qris' ? 'QRIS' : 'Transfer Bank' ?></div>
            <div>Subtotal: Rp <?= number_format((float) $order['subtotal'], 0, ',', '.') ?></div>
            <div>Ongkir: Rp <?= number_format((float) $order['shipping_cost'], 0, ',', '.') ?></div>
            <div class="fs-6 fw-bold text-primary mt-2">Total: Rp <?= number_format((float) ($tx['total_payable'] ?? $order['total_amount']), 0, ',', '.') ?></div>
          </div>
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
        <div class="d-flex justify-content-between align-items-center gap-2 mb-4 overflow-x-auto p-3 rounded-3 bg-success-subtle border border-success-subtle">
          <?php foreach ($steps as $idx => $st): ?>
            <div class="flex-fill text-center" style="min-width: 100px;">
              <div class="rounded-circle mx-auto mb-1 d-flex align-items-center justify-content-center fw-bold text-white <?= $st['done'] ? 'bg-primary' : 'bg-secondary bg-opacity-50' ?>" style="width: 28px; height: 28px; font-size: 0.75rem;">
                <?= $st['done'] ? '<i class="bi bi-check-lg"></i>' : ($idx + 1) ?>
              </div>
              <div class="small <?= $st['done'] ? 'fw-bold text-primary' : 'text-secondary' ?>"><?= esc($st['label']) ?></div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <h4 class="h6 fw-bold mb-2">Daftar Produk</h4>
      <div class="table-responsive mb-4">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-light">
            <tr>
              <th>Produk</th>
              <th>Harga Satuan</th>
              <th>Jumlah</th>
              <th class="text-end">Subtotal</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($items as $item): ?>
              <tr>
                <td><?= esc($item['product_name']) ?></td>
                <td>Rp <?= number_format((float) $item['unit_price'], 0, ',', '.') ?></td>
                <td><?= rtrim(rtrim(number_format((float) $item['quantity'], 2, '.', ''), '0'), '.') ?> <?= esc($item['unit']) ?></td>
                <td class="text-end">Rp <?= number_format((float) $item['subtotal'], 0, ',', '.') ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

      <?php if (! empty($histories)): ?>
        <h4 class="h6 fw-bold mb-2">Riwayat Status</h4>
        <ul class="list-group list-group-flush small">
          <?php foreach ($histories as $h): ?>
            <li class="list-group-item px-0">
              <strong><?= esc(strtoupper(str_replace('_', ' ', $h['new_status']))) ?></strong>
              — <?= esc($h['notes']) ?>
              <span class="text-secondary">(<?= esc($h['created_at'] ?? '') ?>)</span>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
