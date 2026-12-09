<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="card">
  <div class="card-header">
    <h3>Daftar Pesanan Masuk</h3>
  </div>
  <div class="card-body">
    <?php if (empty($orders)): ?>
      <p style="color: var(--slate-500);">Belum ada pesanan masuk.</p>
    <?php else: ?>
      <div class="table-responsive">
        <table class="data-table">
          <thead>
            <tr>
              <th>No. Pesanan</th>
              <th>Pembeli (Petani)</th>
              <th>Total</th>
              <th>Pengiriman</th>
              <th>Status Bayar</th>
              <th>Status Pesanan</th>
              <th>Ubah Status & Resi</th>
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
                  <div style="font-size:11px;color:#6b7280;"><?= esc($order['shipping_address']) ?></div>
                </td>
                <td><span class="badge badge-secondary"><?= esc(str_replace('_', ' ', $order['payment_status'] ?? 'menunggu_pembayaran')) ?></span></td>
                <td><span class="badge badge-primary"><?= esc(str_replace('_', ' ', $order['status'])) ?></span></td>
                <td>
                  <form action="<?= base_url('supplier/pesanan/' . $order['id'] . '/status') ?>" method="post" style="display: flex; flex-direction: column; gap: 0.35rem;">
                    <?= csrf_field() ?>
                    <div style="display:flex;gap:0.35rem;">
                      <select name="status" class="form-control" style="padding: 0.25rem 0.5rem; font-size: 0.8rem;">
                        <?php foreach (['dikonfirmasi', 'diproses', 'dikemas', 'siap_diambil', 'dalam_pengiriman', 'selesai', 'ditolak'] as $st): ?>
                          <option value="<?= $st ?>" <?= $order['status'] === $st ? 'selected' : '' ?>><?= ucwords(str_replace('_', ' ', $st)) ?></option>
                        <?php endforeach; ?>
                      </select>
                      <button type="submit" class="btn btn-outline btn-sm">Simpan</button>
                    </div>
                    <?php if (($order['shipping_method'] ?? 'courier') === 'courier'): ?>
                      <input type="text" name="tracking_number" class="form-control" style="padding:0.2rem 0.45rem;font-size:0.75rem;" placeholder="No. Resi (opsional)" value="<?= esc($order['tracking_number'] ?? '') ?>">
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
