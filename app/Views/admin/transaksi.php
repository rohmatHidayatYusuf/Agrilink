<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="card">
  <div class="card-header" style="display:flex;justify-content:space-between;align-items:center;">
    <h3>Daftar Transaksi Pembelian Saprotan</h3>
    <a href="<?= base_url('admin/rekening') ?>" class="btn btn-outline btn-sm">Kelola Rekening & Konfigurasi</a>
  </div>
  <div class="card-body">
    <div class="table-responsive">
      <table class="data-table">
        <thead>
          <tr>
            <th>No. Pesanan</th>
            <th>Petani</th>
            <th>Supplier</th>
            <th>Total</th>
            <th>Metode</th>
            <th>Status Bayar</th>
            <th>Status Pesanan</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($orders as $o): ?>
            <tr>
              <td><strong><?= esc($o['order_number']) ?></strong><div style="font-size:11px;color:#6b7280;"><?= esc($o['created_at']) ?></div></td>
              <td><?= esc($o['buyer_name']) ?></td>
              <td><?= esc($o['supplier_name']) ?></td>
              <td>Rp <?= number_format((float) $o['total_amount'], 0, ',', '.') ?></td>
              <td><?= ($o['payment_method'] ?? 'bank_transfer') === 'qris' ? 'QRIS' : 'Transfer Bank' ?></td>
              <td><span class="badge badge-primary"><?= esc(str_replace('_', ' ', $o['payment_status'] ?? 'menunggu_pembayaran')) ?></span></td>
              <td><span class="badge badge-secondary"><?= esc(str_replace('_', ' ', $o['status'])) ?></span></td>
              <td><a href="<?= base_url('admin/transaksi/' . $o['id']) ?>" class="btn btn-outline btn-sm">Kelola</a></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
