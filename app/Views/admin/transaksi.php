<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="card border shadow-sm">
  <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
    <h3 class="h6 fw-bold mb-0">Daftar Transaksi Pembelian Saprotan</h3>
    <a href="<?= base_url('admin/rekening') ?>" class="btn btn-outline-primary btn-sm">
      <i class="bi bi-gear me-1"></i> Kelola Rekening &amp; Konfigurasi
    </a>
  </div>
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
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
              <td>
                <strong><?= esc($o['order_number']) ?></strong>
                <div class="text-secondary" style="font-size: 0.75rem;"><?= esc($o['created_at']) ?></div>
              </td>
              <td><?= esc($o['buyer_name']) ?></td>
              <td><?= esc($o['supplier_name']) ?></td>
              <td>Rp <?= number_format((float) $o['total_amount'], 0, ',', '.') ?></td>
              <td><?= ($o['payment_method'] ?? 'bank_transfer') === 'qris' ? 'QRIS' : 'Transfer Bank' ?></td>
              <td><span class="badge text-bg-primary"><?= esc(str_replace('_', ' ', $o['payment_status'] ?? 'menunggu_pembayaran')) ?></span></td>
              <td><span class="badge text-bg-secondary"><?= esc(str_replace('_', ' ', $o['status'])) ?></span></td>
              <td><a href="<?= base_url('admin/transaksi/' . $o['id']) ?>" class="btn btn-outline-secondary btn-sm">Kelola</a></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
