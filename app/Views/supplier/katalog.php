<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div style="margin-bottom: 1.25rem;">
  <button type="button" class="btn btn-primary" data-modal-open="modalTambahProduk">+ Tambah Produk Saprotan</button>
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

<div class="modal-overlay" id="modalTambahProduk">
  <div class="modal-content">
    <div class="modal-header">
      <h3>Tambah Produk Saprotan</h3>
      <button type="button" class="modal-close" data-modal-close>&times;</button>
    </div>
    <form action="<?= base_url('supplier/katalog/store') ?>" method="post" enctype="multipart/form-data">
      <?= csrf_field() ?>
      <div class="modal-body">
        <div class="form-group" style="margin-bottom: 0.85rem;">
          <label class="form-label">Nama Produk</label>
          <input type="text" name="name" class="form-control" required>
        </div>
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem; margin-bottom: 0.85rem;">
          <div class="form-group">
            <label class="form-label">Kategori</label>
            <select name="category" class="form-control">
              <option value="Benih">Benih</option>
              <option value="Pupuk">Pupuk</option>
              <option value="Pestisida">Pestisida</option>
              <option value="Alat">Alat</option>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Satuan</label>
            <input type="text" name="unit" class="form-control" value="kg" required>
          </div>
        </div>
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem; margin-bottom: 0.85rem;">
          <div class="form-group">
            <label class="form-label">Harga (Rp)</label>
            <input type="number" step="100" min="100" name="price" class="form-control" required>
          </div>
          <div class="form-group">
            <label class="form-label">Stok Awal</label>
            <input type="number" step="0.01" min="0" name="stock" class="form-control" required>
          </div>
        </div>
        <div class="form-group" style="margin-bottom: 0.85rem;">
          <label class="form-label">Gambar Produk (JPG/PNG/WEBP, maks. 2MB)</label>
          <input type="file" name="image" class="form-control" accept="image/png,image/jpeg,image/webp">
        </div>
        <div class="form-group">
          <label class="form-label">Deskripsi</label>
          <textarea name="description" class="form-control" rows="2"></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline" data-modal-close>Batal</button>
        <button type="submit" class="btn btn-primary">Simpan Produk</button>
      </div>
    </form>
  </div>
</div>
<?= $this->endSection() ?>
