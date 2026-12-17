<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<style>
  .sp-add-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 1.25rem;
    gap: 1rem;
  }
  .sp-section-card {
    margin-bottom: 1.25rem;
  }
  .sp-form-row {
    display: grid;
    grid-template-columns: 200px 1fr;
    gap: 1rem;
    align-items: start;
    margin-bottom: 1.15rem;
  }
  .sp-form-row:last-child {
    margin-bottom: 0;
  }
  .sp-form-label {
    font-weight: 600;
    color: var(--slate-700, #334155);
    padding-top: 0.45rem;
    font-size: 0.9rem;
  }
  .sp-required {
    color: #dc2626;
    margin-right: 0.2rem;
  }
  .sp-hint {
    display: block;
    font-size: 0.78rem;
    color: var(--slate-500, #64748b);
    margin-top: 0.35rem;
  }
  .sp-grid-2 {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 1rem;
  }
  .sp-upload-box {
    display: flex;
    align-items: center;
    gap: 1rem;
    flex-wrap: wrap;
  }
  .sp-upload-preview {
    width: 112px;
    height: 112px;
    border: 2px dashed var(--slate-300, #cbd5e1);
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    background: var(--slate-50, #f8fafc);
    color: var(--slate-400, #94a3b8);
    font-size: 0.78rem;
    text-align: center;
    padding: 0.35rem;
  }
  .sp-upload-preview img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
  }
  .sp-action-bar {
    display: flex;
    justify-content: flex-end;
    gap: 0.75rem;
    padding: 1rem 1.25rem;
    background: #fff;
    border: 1px solid var(--slate-200, #e2e8f0);
    border-radius: 8px;
    position: sticky;
    bottom: 1rem;
    z-index: 10;
  }
  @media (max-width: 768px) {
    .sp-form-row {
      grid-template-columns: 1fr;
      gap: 0.4rem;
    }
    .sp-grid-2 {
      grid-template-columns: 1fr;
    }
  }
</style>

<div class="sp-add-header">
  <a href="<?= base_url('supplier/katalog') ?>" class="btn btn-outline btn-sm">&larr; Kembali ke Katalog</a>
</div>

<?php if (session()->getFlashdata('errors')): ?>
  <div class="alert alert-danger" style="margin-bottom: 1.25rem; padding: 0.85rem 1rem; border-radius: 8px; background: #fef2f2; border: 1px solid #fecaca; color: #991b1b;">
    <strong>Periksa kembali isian Anda:</strong>
    <ul style="margin: 0.4rem 0 0 1.2rem;">
      <?php foreach ((array) session()->getFlashdata('errors') as $err): ?>
        <li><?= esc($err) ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>

<form action="<?= base_url('supplier/katalog/store') ?>" method="post" enctype="multipart/form-data">
  <?= csrf_field() ?>

  <!-- Informasi Dasar -->
  <div class="card sp-section-card">
    <div class="card-header">
      <h3>1. Informasi Dasar</h3>
    </div>
    <div class="card-body">
      <div class="sp-form-row">
        <label class="sp-form-label" for="productImage">Foto Produk</label>
        <div>
          <div class="sp-upload-box">
            <div class="sp-upload-preview" id="imagePreviewBox">
              <span>Preview Foto</span>
            </div>
            <div>
              <input type="file" id="productImage" name="image" class="form-control" accept="image/png,image/jpeg,image/webp">
              <span class="sp-hint">Format: JPG, JPEG, PNG, WEBP. Maksimal 2 MB. Gunakan foto yang jelas agar menarik pembeli.</span>
            </div>
          </div>
        </div>
      </div>

      <div class="sp-form-row">
        <label class="sp-form-label" for="productName"><span class="sp-required">*</span>Nama Produk</label>
        <div>
          <input type="text" id="productName" name="name" class="form-control" maxlength="150" value="<?= esc(old('name')) ?>" placeholder="Contoh: Pupuk NPK Mutiara 16-16-16 Kemasan 50kg" required>
          <span class="sp-hint">Sertakan merek, jenis, dan ukuran kemasan (maks. 150 karakter).</span>
        </div>
      </div>

      <div class="sp-form-row">
        <label class="sp-form-label" for="productCategory"><span class="sp-required">*</span>Kategori</label>
        <div class="sp-grid-2">
          <div>
            <select id="productCategory" name="category" class="form-control" required>
              <?php $oldCat = old('category', 'Benih'); ?>
              <option value="Benih" <?= $oldCat === 'Benih' ? 'selected' : '' ?>>Benih</option>
              <option value="Pupuk" <?= $oldCat === 'Pupuk' ? 'selected' : '' ?>>Pupuk</option>
              <option value="Pestisida" <?= $oldCat === 'Pestisida' ? 'selected' : '' ?>>Pestisida</option>
              <option value="Alat" <?= $oldCat === 'Alat' ? 'selected' : '' ?>>Alat Pertanian</option>
            </select>
          </div>
          <div>
            <input type="text" name="brand" class="form-control" value="<?= esc(old('brand')) ?>" placeholder="Merek / Produsen (opsional, mis. Meroke, Syngenta)">
          </div>
        </div>
      </div>

      <div class="sp-form-row">
        <label class="sp-form-label" for="productCondition">Kondisi Produk</label>
        <div>
          <?php $oldCond = old('condition', 'Baru'); ?>
          <select id="productCondition" name="condition" class="form-control" style="max-width: 240px;">
            <option value="Baru" <?= $oldCond === 'Baru' ? 'selected' : '' ?>>Baru</option>
            <option value="Bekas" <?= $oldCond === 'Bekas' ? 'selected' : '' ?>>Bekas (Khusus Alat)</option>
          </select>
        </div>
      </div>

      <div class="sp-form-row">
        <label class="sp-form-label" for="productDesc">Deskripsi Produk</label>
        <div>
          <textarea id="productDesc" name="description" class="form-control" rows="5" placeholder="Jelaskan kandungan, dosis pemakaian, manfaat, tanggal kedaluwarsa, atau cara penggunaan produk secara lengkap..."><?= esc(old('description')) ?></textarea>
          <span class="sp-hint">Deskripsi yang lengkap membantu petani memilih produk yang tepat.</span>
        </div>
      </div>
    </div>
  </div>

  <!-- Informasi Penjualan -->
  <div class="card sp-section-card">
    <div class="card-header">
      <h3>2. Informasi Penjualan</h3>
    </div>
    <div class="card-body">
      <div class="sp-form-row">
        <label class="sp-form-label" for="productPrice"><span class="sp-required">*</span>Harga Satuan (Rp)</label>
        <div class="sp-grid-2">
          <div>
            <input type="number" id="productPrice" step="100" min="100" name="price" class="form-control" value="<?= esc(old('price')) ?>" placeholder="Contoh: 125000" required>
          </div>
          <div>
            <input type="text" name="sku" class="form-control" value="<?= esc(old('sku')) ?>" placeholder="Kode SKU (opsional, mis. NPK-16-50KG)">
          </div>
        </div>
      </div>

      <div class="sp-form-row">
        <label class="sp-form-label" for="productStock"><span class="sp-required">*</span>Stok &amp; Satuan</label>
        <div class="sp-grid-2">
          <div>
            <input type="number" id="productStock" step="0.01" min="0" name="stock" class="form-control" value="<?= esc(old('stock')) ?>" placeholder="Stok tersedia, mis. 100" required>
          </div>
          <div>
            <?php $oldUnit = old('unit', 'kg'); ?>
            <input type="text" name="unit" class="form-control" value="<?= esc($oldUnit) ?>" placeholder="Satuan (kg, liter, sak, botol, pcs)" required>
          </div>
        </div>
      </div>

      <div class="sp-form-row">
        <label class="sp-form-label" for="minOrder">Minimal Pembelian</label>
        <div>
          <input type="number" id="minOrder" min="1" name="min_order" class="form-control" style="max-width: 240px;" value="<?= esc(old('min_order', '1')) ?>">
          <span class="sp-hint">Jumlah minimal yang harus dibeli petani dalam satu pesanan.</span>
        </div>
      </div>
    </div>
  </div>

  <!-- Pengiriman & Status -->
  <div class="card sp-section-card">
    <div class="card-header">
      <h3>3. Pengiriman &amp; Status</h3>
    </div>
    <div class="card-body">
      <div class="sp-form-row">
        <label class="sp-form-label" for="productWeight">Berat Produk (gram)</label>
        <div>
          <input type="number" id="productWeight" min="1" name="weight" class="form-control" style="max-width: 240px;" value="<?= esc(old('weight')) ?>" placeholder="Contoh: 1000">
          <span class="sp-hint">Digunakan untuk estimasi ongkos kirim (1000 gram = 1 kg).</span>
        </div>
      </div>

      <div class="sp-form-row">
        <label class="sp-form-label" for="productStatus">Status Publikasi</label>
        <div>
          <?php $oldStatus = old('status', 'active'); ?>
          <select id="productStatus" name="status" class="form-control" style="max-width: 240px;">
            <option value="active" <?= $oldStatus === 'active' ? 'selected' : '' ?>>Aktif (Tampilkan di Katalog)</option>
            <option value="inactive" <?= $oldStatus === 'inactive' ? 'selected' : '' ?>>Nonaktif (Simpan sebagai Arsip)</option>
          </select>
        </div>
      </div>
    </div>
  </div>

  <div class="sp-action-bar">
    <a href="<?= base_url('supplier/katalog') ?>" class="btn btn-outline">Batal</a>
    <button type="submit" class="btn btn-primary">Simpan &amp; Tampilkan</button>
  </div>
</form>

<script>
  (function () {
    const input = document.getElementById('productImage');
    const previewBox = document.getElementById('imagePreviewBox');
    if (!input || !previewBox) return;
    input.addEventListener('change', function () {
      const file = this.files && this.files[0];
      if (!file) {
        previewBox.innerHTML = '<span>Preview Foto</span>';
        return;
      }
      const reader = new FileReader();
      reader.onload = function (e) {
        previewBox.innerHTML = '<img src="' + e.target.result + '" alt="Preview">';
      };
      reader.readAsDataURL(file);
    });
  })();
</script>
<?= $this->endSection() ?>
