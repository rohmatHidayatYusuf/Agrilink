<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container-fluid" style="max-width: 980px; margin: 0 auto;">
  <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
    <a href="<?= base_url('buyer/katalog') ?>" class="btn btn-secondary">&larr; Lanjut Belanja</a>
  </div>

  <?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success mb-3"><?= esc(session()->getFlashdata('success')) ?></div>
  <?php endif; ?>
  <?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger mb-3"><?= esc(session()->getFlashdata('error')) ?></div>
  <?php endif; ?>

  <div class="card" style="border-radius:12px;border:1px solid #e5e7eb;padding:20px;background:#fff;">
    <h3 style="margin:0 0 16px;font-size:18px;color:#111827;">Keranjang Belanja Hasil Tani</h3>

    <?php if (empty($items)): ?>
      <div style="text-align:center;padding:36px;color:#6b7280;">
        <p style="margin:0 0 14px;">Keranjang belanja Anda masih kosong.</p>
        <a href="<?= base_url('buyer/katalog') ?>" class="btn btn-primary" style="background:#15803d;border-color:#15803d;">Jelajahi Katalog Hasil Tani</a>
      </div>
    <?php else: ?>
      <div class="table-responsive">
        <table class="data-table">
          <thead>
            <tr>
              <th>Produk</th>
              <th>Petani</th>
              <th>Harga Satuan</th>
              <th>Jumlah</th>
              <th>Subtotal</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($items as $entry): ?>
              <?php $l = $entry['listing']; ?>
              <tr>
                <td>
                  <strong><?= esc($l['title']) ?></strong><br>
                  <small style="color:#6b7280;">Stok: <?= number_format((float) $l['quantity_available'], 2, ',', '.') ?> <?= esc($l['unit']) ?></small>
                </td>
                <td><?= esc($l['seller_name']) ?></td>
                <td>Rp <?= number_format((float) $l['price_per_unit'], 0, ',', '.') ?> / <?= esc($l['unit']) ?></td>
                <td>
                  <form action="<?= base_url('buyer/keranjang/update') ?>" method="post" style="display:flex;gap:6px;align-items:center;">
                    <?= csrf_field() ?>
                    <input type="hidden" name="harvest_listing_id" value="<?= (int) $l['id'] ?>">
                    <input type="number" step="0.01" min="<?= (float) $l['min_order'] ?>" max="<?= (float) $l['quantity_available'] ?>" name="quantity" value="<?= (float) $entry['quantity'] ?>" class="form-control" style="width:90px;">
                    <button type="submit" class="btn btn-secondary btn-sm">Ubah</button>
                  </form>
                </td>
                <td><strong>Rp <?= number_format((float) $entry['line_total'], 0, ',', '.') ?></strong></td>
                <td>
                  <form action="<?= base_url('buyer/keranjang/remove') ?>" method="post">
                    <?= csrf_field() ?>
                    <input type="hidden" name="harvest_listing_id" value="<?= (int) $l['id'] ?>">
                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

      <div style="margin-top:20px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;border-top:1px solid #e5e7eb;padding-top:16px;">
        <div>
          <div style="font-size:13px;color:#6b7280;">Total Belanja Produk</div>
          <div style="font-size:24px;font-weight:800;color:#15803d;">Rp <?= number_format((float) $subtotal, 0, ',', '.') ?></div>
        </div>
        <a href="<?= base_url('buyer/checkout') ?>" class="btn btn-primary" style="background:#15803d;border-color:#15803d;padding:12px 24px;font-size:15px;font-weight:600;">
          Lanjut ke Checkout &rarr;
        </a>
      </div>
    <?php endif; ?>
  </div>
</div>
<?= $this->endSection() ?>
