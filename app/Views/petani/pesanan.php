<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="card border shadow-sm mb-4">
  <div class="card-header bg-white py-3">
    <h3 class="h6 fw-bold mb-0">Pesanan Penjualan Hasil Tani (Masuk)</h3>
  </div>
  <div class="card-body p-0">
    <?php if (empty($salesOrders)): ?>
      <p class="text-secondary small p-4 mb-0">Belum ada pesanan penjualan masuk.</p>
    <?php else: ?>
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-light">
            <tr>
              <th>No. Pesanan</th>
              <th>Buyer</th>
              <th>Total</th>
              <th>Alamat Kirim</th>
              <th>Status Bayar</th>
              <th>Status Pesanan</th>
              <th>Ubah Status</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($salesOrders as $order): ?>
              <tr>
                <td><strong><?= esc($order['order_number']) ?></strong></td>
                <td><?= esc($order['buyer_name']) ?></td>
                <td>Rp <?= number_format((float) $order['total_amount'], 0, ',', '.') ?></td>
                <td class="small"><?= esc($order['delivery_address']) ?></td>
                <td><span class="badge text-bg-success"><?= esc(str_replace('_', ' ', $order['payment_status'] ?? 'menunggu_pembayaran')) ?></span></td>
                <td><span class="badge text-bg-primary"><?= esc(str_replace('_', ' ', $order['status'])) ?></span></td>
                <td>
                  <form action="<?= base_url('petani/pesanan/sales/' . $order['id'] . '/status') ?>" method="post" class="d-flex gap-1">
                    <?= csrf_field() ?>
                    <select name="status" class="form-select form-select-sm">
                      <?php foreach (['dikonfirmasi', 'diproses', 'dikirim', 'selesai', 'ditolak'] as $st): ?>
                        <option value="<?= $st ?>" <?= $order['status'] === $st ? 'selected' : '' ?>><?= ucfirst($st) ?></option>
                      <?php endforeach; ?>
                    </select>
                    <button type="submit" class="btn btn-outline-primary btn-sm">Simpan</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</div>

<div class="card border shadow-sm">
  <div class="card-header bg-white py-3">
    <h3 class="h6 fw-bold mb-0">Riwayat Pembelian Saprotan</h3>
  </div>
  <div class="card-body p-0">
    <?php if (empty($supplyOrders)): ?>
      <p class="text-secondary small p-4 mb-0">Belum ada pembelian saprotan.</p>
    <?php else: ?>
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-light">
            <tr>
              <th>No. Pesanan</th>
              <th>Supplier</th>
              <th>Total</th>
              <th>Pengiriman</th>
              <th>Pembayaran</th>
              <th>Status Bayar</th>
              <th>Status Pesanan</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($supplyOrders as $order): ?>
              <tr>
                <td>
                  <strong><?= esc($order['order_number']) ?></strong>
                  <div class="text-secondary" style="font-size: 0.75rem;"><?= esc($order['created_at']) ?></div>
                </td>
                <td><?= esc($order['supplier_name']) ?></td>
                <td>Rp <?= number_format((float) $order['total_amount'], 0, ',', '.') ?></td>
                <td class="small"><?= ($order['shipping_method'] ?? 'courier') === 'pickup' ? 'Pick Up' : esc(($order['courier_name'] ?? 'Kurir') . ' ' . ($order['courier_service'] ?? '')) ?></td>
                <td class="small"><?= ($order['payment_method'] ?? 'bank_transfer') === 'qris' ? 'QRIS' : 'Transfer Bank' ?></td>
                <td><span class="badge text-bg-primary"><?= esc(str_replace('_', ' ', $order['payment_status'] ?? 'menunggu_pembayaran')) ?></span></td>
                <td><span class="badge text-bg-secondary"><?= esc(str_replace('_', ' ', $order['status'])) ?></span></td>
                <td>
                  <div class="d-flex gap-1 flex-wrap">
                    <a href="<?= base_url('petani/pesanan/detail/' . $order['id']) ?>" class="btn btn-outline-secondary btn-sm">Detail</a>
                    <?php if (in_array($order['payment_status'] ?? 'menunggu_pembayaran', ['menunggu_pembayaran', 'ditolak'], true) && $order['status'] !== 'dibatalkan'): ?>
                      <a href="<?= base_url('petani/payment/' . $order['id']) ?>" class="btn btn-primary btn-sm">Bayar</a>
                    <?php endif; ?>
                    <?php if ($order['status'] === 'menunggu_konfirmasi' && ($order['payment_status'] ?? '') !== 'dibayar'): ?>
                      <form action="<?= base_url('petani/pesanan/' . $order['id'] . '/cancel') ?>" method="post" onsubmit="return confirm('Batalkan pesanan ini?');">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-outline-danger btn-sm">Batalkan</button>
                      </form>
                    <?php endif; ?>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</div>
<?= $this->endSection() ?>
