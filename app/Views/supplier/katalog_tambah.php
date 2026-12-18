<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="mb-3">
  <a href="<?= base_url('supplier/katalog') ?>" class="btn btn-outline-secondary btn-sm">
    <i class="bi bi-arrow-left me-1"></i> Kembali ke Katalog
  </a>
</div>

<form action="<?= base_url('supplier/katalog/store') ?>" method="post" enctype="multipart/form-data">
  <?= csrf_field() ?>

  <!-- Informasi Dasar -->
  <div class="card border shadow-sm mb-4">
    <div class="card-header bg-white py-3">
      <h3 class="h6 fw-bold mb-0">1. Informasi Dasar</h3>
    </div>
    <div class="card-body">
      <div class="row g-3 mb-3 align-items-start">
        <label class="col-md-3 col-form-label fw-semibold small" for="productImage">Foto Produk</label>
        <div class="col-md-9">
          <div class="d-flex align-items-center gap-3 flex-wrap">
            <div class="border border-2 border-dashed rounded-3 bg-light d-flex align-items-center justify-content-center overflow-hidden text-secondary small text-center p-1" id="imagePreviewBox" style="width: 112px; height: 112px;">
              <span>Preview Foto</span>
            </div>
            <div class="flex-grow-1">
              <input type="file" id="productImage" name="image" class="form-control" accept="image/png,image/jpeg,image/webp">
              <div class="form-text">Format: JPG, JPEG, PNG, WEBP. Maksimal 2 MB. Gunakan foto yang jelas agar menarik pembeli.</div>
            </div>
          </div>
        </div>
      </div>

      <div class="row g-3 mb-3 align-items-start">
        <label class="col-md-3 col-form-label fw-semibold small" for="productName"><span class="text-danger me-1">*</span>Nama Produk</label>
        <div class="col-md-9">
          <input type="text" id="productName" name="name" class="form-control" maxlength="150" value="<?= esc(old('name')) ?>" placeholder="Contoh: Pupuk NPK Mutiara 16-16-16 Kemasan 50kg" required>
          <div class="form-text">Sertakan merek, jenis, dan ukuran kemasan (maks. 150 karakter).</div>
        </div>
      </div>

      <div class="row g-3 mb-3 align-items-start">
        <label class="col-md-3 col-form-label fw-semibold small" for="productCategory"><span class="text-danger me-1">*</span>Kategori</label>
        <div class="col-md-9">
          <div class="row g-2">
            <div class="col-sm-6">
              <select id="productCategory" name="category" class="form-select" required>
                <?php $oldCat = old('category', 'Benih'); ?>
                <option value="Benih" <?= $oldCat === 'Benih' ? 'selected' : '' ?>>Benih</option>
                <option value="Pupuk" <?= $oldCat === 'Pupuk' ? 'selected' : '' ?>>Pupuk</option>
                <option value="Pestisida" <?= $oldCat === 'Pestisida' ? 'selected' : '' ?>>Pestisida</option>
                <option value="Alat" <?= $oldCat === 'Alat' ? 'selected' : '' ?>>Alat Pertanian</option>
              </select>
            </div>
            <div class="col-sm-6">
              <input type="text" name="brand" class="form-control" value="<?= esc(old('brand')) ?>" placeholder="Merek / Produsen (opsional, mis. Meroke, Syngenta)">
            </div>
          </div>
        </div>
      </div>

      <div class="row g-3 mb-3 align-items-start">
        <label class="col-md-3 col-form-label fw-semibold small" for="productCondition">Kondisi Produk</label>
        <div class="col-md-9">
          <?php $oldCond = old('condition', 'Baru'); ?>
          <select id="productCondition" name="condition" class="form-select" style="max-width: 260px;">
            <option value="Baru" <?= $oldCond === 'Baru' ? 'selected' : '' ?>>Baru</option>
            <option value="Bekas" <?= $oldCond === 'Bekas' ? 'selected' : '' ?>>Bekas (Khusus Alat)</option>
          </select>
        </div>
      </div>

      <div class="row g-3 align-items-start">
        <label class="col-md-3 col-form-label fw-semibold small" for="productDesc">Deskripsi Produk</label>
        <div class="col-md-9">
          <textarea id="productDesc" name="description" class="form-control" rows="5" placeholder="Jelaskan kandungan, dosis pemakaian, manfaat, tanggal kedaluwarsa, atau cara penggunaan produk secara lengkap..."><?= esc(old('description')) ?></textarea>
          <div class="form-text">Deskripsi yang lengkap membantu petani memilih produk yang tepat.</div>
        </div>
      </div>
    </div>
  </div>

  <!-- Informasi Penjualan -->
  <div class="card border shadow-sm mb-4">
    <div class="card-header bg-white py-3">
      <h3 class="h6 fw-bold mb-0">2. Informasi Penjualan</h3>
    </div>
    <div class="card-body">
      <div class="row g-3 mb-3 align-items-start">
        <label class="col-md-3 col-form-label fw-semibold small" for="productPrice"><span class="text-danger me-1">*</span>Harga Satuan (Rp)</label>
        <div class="col-md-9">
          <div class="row g-2">
            <div class="col-sm-6">
              <input type="number" id="productPrice" step="100" min="100" name="price" class="form-control" value="<?= esc(old('price')) ?>" placeholder="Contoh: 125000" required>
            </div>
            <div class="col-sm-6">
              <input type="text" name="sku" class="form-control" value="<?= esc(old('sku')) ?>" placeholder="Kode SKU (opsional, mis. NPK-16-50KG)">
            </div>
          </div>
        </div>
      </div>

      <div class="row g-3 mb-3 align-items-start">
        <label class="col-md-3 col-form-label fw-semibold small" for="productStock"><span class="text-danger me-1">*</span>Stok &amp; Satuan</label>
        <div class="col-md-9">
          <div class="row g-2">
            <div class="col-sm-6">
              <input type="number" id="productStock" step="0.01" min="0" name="stock" class="form-control" value="<?= esc(old('stock')) ?>" placeholder="Stok tersedia, mis. 100" required>
            </div>
            <div class="col-sm-6">
              <?php $oldUnit = old('unit', 'kg'); ?>
              <input type="text" name="unit" class="form-control" value="<?= esc($oldUnit) ?>" placeholder="Satuan (kg, liter, sak, botol, pcs)" required>
            </div>
          </div>
        </div>
      </div>

      <div class="row g-3 align-items-start">
        <label class="col-md-3 col-form-label fw-semibold small" for="minOrder">Minimal Pembelian</label>
        <div class="col-md-9">
          <input type="number" id="minOrder" min="1" name="min_order" class="form-control" style="max-width: 260px;" value="<?= esc(old('min_order', '1')) ?>">
          <div class="form-text">Jumlah minimal yang harus dibeli petani dalam satu pesanan.</div>
        </div>
      </div>
    </div>
  </div>

  <!-- Pengiriman & Status -->
  <div class="card border shadow-sm mb-4">
    <div class="card-header bg-white py-3">
      <h3 class="h6 fw-bold mb-0">3. Pengiriman &amp; Status</h3>
    </div>
    <div class="card-body">
      <div class="row g-3 mb-3 align-items-start">
        <label class="col-md-3 col-form-label fw-semibold small" for="productWeight">Berat Produk (gram)</label>
        <div class="col-md-9">
          <input type="number" id="productWeight" min="1" name="weight" class="form-control" style="max-width: 260px;" value="<?= esc(old('weight')) ?>" placeholder="Contoh: 1000">
          <div class="form-text">Digunakan untuk estimasi ongkos kirim (1000 gram = 1 kg).</div>
        </div>
      </div>

      <div class="row g-3 align-items-start">
        <label class="col-md-3 col-form-label fw-semibold small" for="productStatus">Status Publikasi</label>
        <div class="col-md-9">
          <?php $oldStatus = old('status', 'active'); ?>
          <select id="productStatus" name="status" class="form-select" style="max-width: 260px;">
            <option value="active" <?= $oldStatus === 'active' ? 'selected' : '' ?>>Aktif (Tampilkan di Katalog)</option>
            <option value="inactive" <?= $oldStatus === 'inactive' ? 'selected' : '' ?>>Nonaktif (Simpan sebagai Arsip)</option>
          </select>
        </div>
      </div>
    </div>
  </div>

  <div class="card border shadow-sm sticky-bottom">
    <div class="card-body py-3 d-flex justify-content-end gap-2">
      <a href="<?= base_url('supplier/katalog') ?>" class="btn btn-outline-secondary">Batal</a>
      <button type="submit" class="btn btn-primary">
        <i class="bi bi-check-lg me-1"></i> Simpan &amp; Tampilkan
      </button>
    </div>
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
        previewBox.innerHTML = '<img src="' + e.target.result + '" alt="Preview" class="w-100 h-100 object-fit-cover">';
      };
      reader.readAsDataURL(file);
    });
  })();
</script>
<?= $this->endSection() ?>
