<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="card" style="margin-bottom: 1.5rem;">
  <div class="card-header">
    <h3>Pesanan Penjualan Hasil Tani (Masuk)</h3>
  </div>
  <div class="card-body">
    <?php if (empty($salesOrders)): ?>
      <p style="color: var(--slate-500);">Belum ada pesanan penjualan masuk.</p>
    <?php else: ?>
      <div class="table-responsive">
        <table class="data-table">
          <thead>
            <tr>
              <th>No. Pesanan</th>
              <th>Buyer</th>
              <th>Total</th>
              <th>Alamat Kirim</th>
              <th>Status</th>
              <th>Ubah Status</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($salesOrders as $order): ?>
              <tr>
                <td><strong><?= esc($order['order_number']) ?></strong></td>
                <td><?= esc($order['buyer_name']) ?></td>
                <td>Rp <?= number_format((float) $order['total_amount'], 0, ',', '.') ?></td>
                <td><?= esc($order['delivery_address']) ?></td>
                <td><span class="badge badge-primary"><?= esc(str_replace('_', ' ', $order['status'])) ?></span></td>
                <td>
                  <form action="<?= base_url('petani/pesanan/sales/' . $order['id'] . '/status') ?>" method="post" style="display: flex; gap: 0.35rem;">
                    <?= csrf_field() ?>
                    <select name="status" class="form-control" style="padding: 0.25rem 0.5rem; font-size: 0.8rem;">
                      <?php foreach (['dikonfirmasi', 'diproses', 'selesai', 'ditolak'] as $st): ?>
                        <option value="<?= $st ?>" <?= $order['status'] === $st ? 'selected' : '' ?>><?= ucfirst($st) ?></option>
                      <?php endforeach; ?>
                    </select>
                    <button type="submit" class="btn btn-outline btn-sm">Simpan</button>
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

<div class="card">
  <div class="card-header">
    <h3>Riwayat Pembelian Saprotan</h3>
  </div>
  <div class="card-body">
    <?php if (empty($supplyOrders)): ?>
      <p style="color: var(--slate-500);">Belum ada pembelian saprotan.</p>
    <?php else: ?>
      <div class="table-responsive">
        <table class="data-table">
          <thead>
            <tr>
              <th>No. Pesanan</th>
              <th>Supplier</th>
              <th>Total</th>
              <th>Alamat Pengiriman</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($supplyOrders as $order): ?>
              <tr>
                <td><strong><?= esc($order['order_number']) ?></strong></td>
                <td><?= esc($order['supplier_name']) ?></td>
                <td>Rp <?= number_format((float) $order['total_amount'], 0, ',', '.') ?></td>
                <td><?= esc($order['shipping_address']) ?></td>
                <td><span class="badge badge-secondary"><?= esc(str_replace('_', ' ', $order['status'])) ?></span></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</div>
<?= $this->endSection() ?>
