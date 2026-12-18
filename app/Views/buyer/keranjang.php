<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="mx-auto" style="max-width: 980px;">
  <div class="mb-3">
    <a href="<?= base_url('buyer/katalog') ?>" class="btn btn-outline-secondary btn-sm">
      <i class="bi bi-arrow-left me-1"></i> Lanjut Belanja
    </a>
  </div>

  <div class="card border shadow-sm">
    <div class="card-header bg-white py-3">
      <h3 class="h6 fw-bold mb-0">Keranjang Belanja Hasil Tani</h3>
    </div>
    <div class="card-body">
      <?php if (empty($items)): ?>
        <div class="text-center py-5 text-secondary">
          <i class="bi bi-cart-x fs-1 d-block mb-2 opacity-50"></i>
          <p class="mb-3">Keranjang belanja Anda masih kosong.</p>
          <a href="<?= base_url('buyer/katalog') ?>" class="btn btn-primary">Jelajahi Katalog Hasil Tani</a>
        </div>
      <?php else: ?>
        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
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
                    <small class="text-secondary">Stok: <?= number_format((float) $l['quantity_available'], 2, ',', '.') ?> <?= esc($l['unit']) ?></small>
                  </td>
                  <td><?= esc($l['seller_name']) ?></td>
                  <td>Rp <?= number_format((float) $l['price_per_unit'], 0, ',', '.') ?> / <?= esc($l['unit']) ?></td>
                  <td>
                    <form action="<?= base_url('buyer/keranjang/update') ?>" method="post" class="d-flex gap-1 align-items-center">
                      <?= csrf_field() ?>
                      <input type="hidden" name="harvest_listing_id" value="<?= (int) $l['id'] ?>">
                      <input type="number" step="0.01" min="<?= (float) $l['min_order'] ?>" max="<?= (float) $l['quantity_available'] ?>" name="quantity" value="<?= (float) $entry['quantity'] ?>" class="form-control form-control-sm" style="width: 90px;">
                      <button type="submit" class="btn btn-outline-secondary btn-sm">Ubah</button>
                    </form>
                  </td>
                  <td><strong>Rp <?= number_format((float) $entry['line_total'], 0, ',', '.') ?></strong></td>
                  <td>
                    <form action="<?= base_url('buyer/keranjang/remove') ?>" method="post">
                      <?= csrf_field() ?>
                      <input type="hidden" name="harvest_listing_id" value="<?= (int) $l['id'] ?>">
                      <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                    </form>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>

        <div class="mt-4 pt-3 border-top d-flex justify-content-between align-items-center flex-wrap gap-3">
          <div>
            <div class="small text-secondary">Total Belanja Produk</div>
            <div class="fs-4 fw-bold text-primary">Rp <?= number_format((float) $subtotal, 0, ',', '.') ?></div>
          </div>
          <a href="<?= base_url('buyer/checkout') ?>" class="btn btn-primary px-4 py-2 fw-semibold">
            Lanjut ke Checkout <i class="bi bi-arrow-right ms-1"></i>
          </a>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
