<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="mb-3">
  <a href="<?= base_url('admin/transaksi') ?>" class="btn btn-outline-secondary btn-sm">
    <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Transaksi
  </a>
</div>

<div class="row g-4 align-items-start">
  <div class="col-lg-8">
    <div class="card border shadow-sm">
      <div class="card-header bg-white py-3">
        <h3 class="h6 fw-bold mb-0">Pesanan <?= esc($order['order_number']) ?></h3>
      </div>
      <div class="card-body">
        <div class="small text-secondary mb-4">
          Petani: <strong class="text-dark"><?= esc($order['buyer_name']) ?></strong> |
          Supplier: <strong class="text-dark"><?= esc($order['supplier_name']) ?></strong><br>
          Metode Pengiriman: <strong class="text-dark"><?= $order['shipping_method'] === 'pickup' ? 'Pick Up' : esc($order['courier_name'] . ' - ' . $order['courier_service']) ?></strong><br>
          Alamat: <?= esc($order['shipping_address']) ?>
        </div>

        <h4 class="h6 fw-bold mb-2">Item Pesanan</h4>
        <div class="table-responsive mb-3">
          <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
              <tr>
                <th>Produk</th>
                <th>Harga</th>
                <th>Qty</th>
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

        <div class="text-end fs-6 fw-bold text-primary">
          Total Tagihan: Rp <?= number_format((float) ($tx['total_payable'] ?? $order['total_amount']), 0, ',', '.') ?>
        </div>
      </div>
    </div>
  </div>

  <div class="col-lg-4 d-flex flex-column gap-3">
    <div class="card border shadow-sm">
      <div class="card-header bg-white py-3">
        <h4 class="h6 fw-bold mb-0">Verifikasi Pembayaran</h4>
      </div>
      <div class="card-body">
        <div class="small mb-3">
          Metode: <strong><?= strtoupper($order['payment_method'] ?? 'bank_transfer') ?></strong><br>
          Status: <span class="badge text-bg-primary"><?= esc(strtoupper(str_replace('_', ' ', $order['payment_status'] ?? 'menunggu_pembayaran'))) ?></span>
        </div>

        <?php if ($order['payment_method'] === 'qris'): ?>
          <div class="alert alert-light border small text-secondary mb-0">
            Pembayaran QRIS diverifikasi otomatis oleh webhook payment gateway. Admin tidak dapat mengubah status pembayaran QRIS secara manual.
          </div>
        <?php elseif (! empty($proofs)): $latest = $proofs[0]; ?>
          <div class="border rounded p-3 mb-3 small bg-light">
            <div>Pengirim: <strong><?= esc($latest['sender_name']) ?></strong> (<?= esc($latest['bank_origin']) ?>)</div>
            <div>Nominal: <strong>Rp <?= number_format((float) $latest['transfer_amount'], 0, ',', '.') ?></strong></div>
            <div class="mt-2">
              <a href="<?= base_url($latest['file_path']) ?>" target="_blank" class="btn btn-outline-primary btn-sm">
                <i class="bi bi-image me-1"></i> Lihat Bukti Transfer
              </a>
            </div>
          </div>

          <?php if ($latest['verification_status'] === 'pending'): ?>
            <form action="<?= base_url('admin/transaksi/' . $order['id'] . '/verify') ?>" method="post" class="mb-2">
              <?= csrf_field() ?>
              <input type="hidden" name="action" value="approve">
              <button type="submit" class="btn btn-primary w-100">Setujui Pembayaran</button>
            </form>
            <form action="<?= base_url('admin/transaksi/' . $order['id'] . '/verify') ?>" method="post">
              <?= csrf_field() ?>
              <input type="hidden" name="action" value="reject">
              <input type="text" name="rejection_reason" class="form-control mb-2" placeholder="Alasan penolakan..." required>
              <button type="submit" class="btn btn-outline-danger w-100">Tolak Pembayaran</button>
            </form>
          <?php endif; ?>
        <?php else: ?>
          <div class="small text-secondary">Belum ada bukti transfer yang diunggah.</div>
        <?php endif; ?>
      </div>
    </div>

    <div class="card border shadow-sm">
      <div class="card-header bg-white py-3">
        <h4 class="h6 fw-bold mb-0">Ubah Status Pesanan</h4>
      </div>
      <div class="card-body">
        <form action="<?= base_url('admin/transaksi/' . $order['id'] . '/status') ?>" method="post">
          <?= csrf_field() ?>
          <select name="status" class="form-select mb-2">
            <?php foreach (['menunggu_konfirmasi', 'dikonfirmasi', 'diproses', 'siap_diambil', 'dalam_pengiriman', 'selesai', 'dibatalkan', 'ditolak'] as $st): ?>
              <option value="<?= $st ?>" <?= $order['status'] === $st ? 'selected' : '' ?>><?= ucwords(str_replace('_', ' ', $st)) ?></option>
            <?php endforeach; ?>
          </select>
          <input type="text" name="notes" class="form-control mb-2" placeholder="Catatan perubahan status (opsional)">
          <button type="submit" class="btn btn-outline-primary w-100">Simpan Status</button>
        </form>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
