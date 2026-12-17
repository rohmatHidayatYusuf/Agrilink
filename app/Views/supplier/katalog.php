<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div style="margin-bottom: 1.25rem;">
  <a href="<?= base_url('supplier/katalog/tambah') ?>" class="btn btn-primary">+ Tambah Produk Saprotan</a>
</div>

<div class="card">
  <div class="card-header">
    <h3>Daftar Produk Saya</h3>
  </div>
  <div class="card-body">
    <?php if (empty($products)): ?>
      <p style="color: var(--slate-500);">Belum ada produk di katalog Anda.</p>
    <?php else: ?>
      <div class="table-responsive">
        <table class="data-table">
          <thead>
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
                      style="width: 48px; height: 48px; object-fit: cover; border-radius: 4px; border: 1px solid var(--slate-200); display: block;"
                    >
                  <?php else: ?>
                    <span class="badge badge-neutral">Belum ada</span>
                  <?php endif; ?>
                </td>
                <td><strong><?= esc($prod['name']) ?></strong></td>
                <td><?= esc($prod['category']) ?></td>
                <td>
                  <input type="number" step="100" min="100" name="price" form="<?= $formId ?>" class="form-control" value="<?= esc($prod['price']) ?>" style="width: 120px;">
                </td>
                <td>
                  <div style="display: flex; align-items: center; gap: 0.35rem;">
                    <input type="number" step="0.01" min="0" name="stock" form="<?= $formId ?>" class="form-control" value="<?= esc($prod['stock']) ?>" style="width: 90px;">
                    <span><?= esc($prod['unit']) ?></span>
                  </div>
                </td>
                <td>
                  <select name="status" form="<?= $formId ?>" class="form-control" style="width: 110px;">
                    <option value="active" <?= $prod['status'] === 'active' ? 'selected' : '' ?>>Active</option>
                    <option value="inactive" <?= $prod['status'] === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                  </select>
                </td>
                <td>
                  <input type="file" name="image" form="<?= $formId ?>" class="form-control" accept="image/png,image/jpeg,image/webp" style="width: 170px; font-size: 0.75rem; padding: 0.25rem;">
                </td>
                <td>
                  <form id="<?= $formId ?>" action="<?= base_url('supplier/katalog/update/' . $prod['id']) ?>" method="post" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-outline btn-sm">Update</button>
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
