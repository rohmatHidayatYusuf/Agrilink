<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="card border shadow-sm">
  <div class="card-header bg-white py-3">
    <h3 class="h6 fw-bold mb-0">Daftar Pesanan Masuk</h3>
  </div>
  <div class="card-body p-0">
    <?php if (empty($orders)): ?>
      <p class="text-secondary small p-4 mb-0">Belum ada pesanan masuk.</p>
    <?php else: ?>
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-light">
            <tr>
              <th>No. Pesanan</th>
              <th>Pembeli (Petani)</th>
              <th>Total</th>
              <th>Pengiriman</th>
              <th>Status Bayar</th>
              <th>Status Pesanan</th>
              <th>Ubah Status &amp; Resi</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($orders as $order): ?>
              <tr>
                <td><strong><?= esc($order['order_number']) ?></strong></td>
                <td><?= esc($order['buyer_name']) ?></td>
                <td>Rp <?= number_format((float) $order['total_amount'], 0, ',', '.') ?></td>
                <td>
                  <?= ($order['shipping_method'] ?? 'courier') === 'pickup' ? 'Pick Up' : esc($order['courier_name'] ?? 'Kurir') ?>
                  <div class="text-secondary" style="font-size: 0.75rem;"><?= esc($order['shipping_address']) ?></div>
                </td>
                <td><span class="badge text-bg-secondary"><?= esc(str_replace('_', ' ', $order['payment_status'] ?? 'menunggu_pembayaran')) ?></span></td>
                <td><span class="badge text-bg-primary"><?= esc(str_replace('_', ' ', $order['status'])) ?></span></td>
                <td>
                  <form action="<?= base_url('supplier/pesanan/' . $order['id'] . '/status') ?>" method="post" class="d-flex flex-column gap-1">
                    <?= csrf_field() ?>
                    <div class="d-flex gap-1">
                      <select name="status" class="form-select form-select-sm">
                        <?php foreach (['dikonfirmasi', 'diproses', 'dikemas', 'siap_diambil', 'dalam_pengiriman', 'selesai', 'ditolak'] as $st): ?>
                          <option value="<?= $st ?>" <?= $order['status'] === $st ? 'selected' : '' ?>><?= ucwords(str_replace('_', ' ', $st)) ?></option>
                        <?php endforeach; ?>
                      </select>
                      <button type="submit" class="btn btn-outline-primary btn-sm">Simpan</button>
                    </div>
                    <?php if (($order['shipping_method'] ?? 'courier') === 'courier'): ?>
                      <input type="text" name="tracking_number" class="form-control form-control-sm" placeholder="No. Resi (opsional)" value="<?= esc($order['tracking_number'] ?? '') ?>">
                    <?php endif; ?>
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
<?= $this->endSection() ?>
