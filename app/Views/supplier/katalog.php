<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="mb-3">
  <a href="<?= base_url('supplier/katalog/tambah') ?>" class="btn btn-primary">
    <i class="bi bi-plus-lg me-1"></i> Tambah Produk Saprotan
  </a>
</div>

<div class="card border shadow-sm">
  <div class="card-header bg-white py-3">
    <h3 class="h6 fw-bold mb-0">Daftar Produk Saya</h3>
  </div>
  <div class="card-body p-0">
    <?php if (empty($products)): ?>
      <p class="text-secondary small p-4 mb-0">Belum ada produk di katalog Anda.</p>
    <?php else: ?>
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-light">
            <tr>
              <th>Gambar</th>
              <th>Nama Produk</th>
              <th>Kategori</th>
              <th>Harga (Rp)</th>
              <th>Stok</th>
              <th>Status</th>
              <th>Ganti Gambar</th>
              <th>Simpan</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($products as $prod): ?>
              <?php
                $formId = 'updateProductForm' . (int) $prod['id'];
                $img = trim((string) ($prod['image'] ?? ''));
                $imgUrl = $img !== '' ? (str_starts_with($img, 'http') ? $img : base_url($img)) : '';
              ?>
              <tr>
                <td>
                  <?php if ($imgUrl !== ''): ?>
                    <img
                      src="<?= esc($imgUrl) ?>"
                      alt="<?= esc($prod['name']) ?>"
                      class="rounded border object-fit-cover"
                      style="width: 48px; height: 48px;"
                    >
                  <?php else: ?>
                    <span class="badge text-bg-secondary">Belum ada</span>
                  <?php endif; ?>
                </td>
                <td><strong><?= esc($prod['name']) ?></strong></td>
                <td><span class="badge text-bg-light border"><?= esc($prod['category']) ?></span></td>
                <td>
                  <input type="number" step="100" min="100" name="price" form="<?= $formId ?>" class="form-control form-control-sm" value="<?= esc($prod['price']) ?>" style="width: 120px;">
                </td>
                <td>
                  <div class="d-flex align-items-center gap-1">
                    <input type="number" step="0.01" min="0" name="stock" form="<?= $formId ?>" class="form-control form-control-sm" value="<?= esc($prod['stock']) ?>" style="width: 85px;">
                    <span class="small text-secondary"><?= esc($prod['unit']) ?></span>
                  </div>
                </td>
                <td>
                  <select name="status" form="<?= $formId ?>" class="form-select form-select-sm" style="width: 110px;">
                    <option value="active" <?= $prod['status'] === 'active' ? 'selected' : '' ?>>Active</option>
                    <option value="inactive" <?= $prod['status'] === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                  </select>
                </td>
                <td>
                  <input type="file" name="image" form="<?= $formId ?>" class="form-control form-control-sm" accept="image/png,image/jpeg,image/webp" style="width: 175px;">
                </td>
                <td>
                  <form id="<?= $formId ?>" action="<?= base_url('supplier/katalog/update/' . $prod['id']) ?>" method="post" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-outline-primary btn-sm">Update</button>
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
