<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="mx-auto d-flex flex-column gap-4" style="max-width: 1120px;">
  <!-- Bagian 1: Pilih Hasil Panen -->
  <div class="card border shadow-sm">
    <div class="card-body p-4">
      <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <div>
          <h3 class="h5 fw-bold mb-1">Bagian 1 – Pilih Hasil Panen</h3>
          <p class="small text-secondary mb-0">Pilih catatan panen milik Anda yang masih memiliki sisa stok untuk ditawarkan di marketplace.</p>
        </div>
        <a href="<?= base_url('petani/pasar') ?>" class="btn btn-outline-secondary btn-sm">
          <i class="bi bi-arrow-left me-1"></i> Kembali ke Pasar
        </a>
      </div>

      <?php if (empty($records)): ?>
        <div class="text-center p-4 text-secondary border border-dashed rounded-3">
          Belum ada catatan hasil panen. Silakan catat hasil panen terlebih dahulu di menu <strong>Pencatatan Panen</strong>.
        </div>
      <?php else: ?>
        <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-3" id="recordGrid">
          <?php foreach ($records as $rec): ?>
            <?php $hasStock = (float) $rec['remaining_qty'] > 0; ?>
            <div class="col">
              <div class="card h-100 border-2 hl-record-item <?= $hasStock ? '' : 'opacity-75 bg-light' ?>"
                   data-record-id="<?= (int) $rec['id'] ?>"
                   data-commodity="<?= esc($rec['commodity']) ?>"
                   data-date="<?= esc(date('d M Y', strtotime($rec['harvest_date']))) ?>"
                   data-farm="<?= esc($rec['farm_name'] ?: ($rec['plan_commodity'] ?: '-')) ?>"
                   data-total="<?= (float) $rec['quantity'] ?>"
                   data-allocated="<?= (float) $rec['allocated_qty'] ?>"
                   data-sold="<?= (float) $rec['quantity_sold'] ?>"
                   data-remaining="<?= (float) $rec['remaining_qty'] ?>"
                   data-unit="<?= esc($rec['unit']) ?>"
                   data-location="<?= esc($rec['storage_location'] ?? '') ?>"
                   data-notes="<?= esc($rec['quality_notes'] ?? '') ?>">
                <div class="card-body d-flex flex-column justify-content-between gap-3">
                  <div>
                    <div class="d-flex justify-content-between align-items-start gap-2">
                      <h4 class="h6 fw-bold mb-0"><?= esc($rec['commodity']) ?></h4>
                      <span class="badge <?= $hasStock ? 'text-bg-success' : 'text-bg-danger' ?>">
                        <?= $hasStock ? 'Tersedia' : 'Stok Habis' ?>
                      </span>
                    </div>
                    <div class="small text-secondary mt-2">
                      <div>Tanggal Panen: <strong class="text-dark"><?= esc(date('d M Y', strtotime($rec['harvest_date']))) ?></strong></div>
                      <div>Lahan / Rencana: <strong class="text-dark"><?= esc($rec['farm_name'] ?: ($rec['plan_commodity'] ?: '-')) ?></strong></div>
                      <?php if (! empty($rec['quality_notes'])): ?>
                        <div>Catatan: <?= esc($rec['quality_notes']) ?></div>
                      <?php endif; ?>
                    </div>
                  </div>

                  <div>
                    <div class="row g-1 bg-light rounded-2 p-2 text-center mb-2" style="font-size: 0.72rem;">
                      <div class="col-4">
                        <span class="text-secondary d-block">Total Panen</span>
                        <strong><?= number_format((float) $rec['quantity'], 2, ',', '.') ?> <?= esc($rec['unit']) ?></strong>
                      </div>
                      <div class="col-4">
                        <span class="text-secondary d-block">Ditawarkan</span>
                        <strong><?= number_format((float) $rec['allocated_qty'], 2, ',', '.') ?> <?= esc($rec['unit']) ?></strong>
                      </div>
                      <div class="col-4">
                        <span class="text-secondary d-block">Sisa Stok</span>
                        <strong class="<?= $hasStock ? 'text-primary' : 'text-danger' ?>"><?= number_format((float) $rec['remaining_qty'], 2, ',', '.') ?> <?= esc($rec['unit']) ?></strong>
                      </div>
                    </div>
                    <button type="button"
                            class="btn btn-primary w-100 btn-sm select-record-btn"
                            <?= $hasStock ? '' : 'disabled' ?>>
                      <?= $hasStock ? 'Pilih Hasil Panen' : 'Stok Tidak Tersedia' ?>
                    </button>
                  </div>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>

  <!-- Bagian 2: Informasi Penjualan -->
  <div class="card border shadow-sm" id="salesFormCard" style="display:none;">
    <div class="card-body p-4">
      <h3 class="h5 fw-bold mb-1">Bagian 2 – Informasi Penjualan</h3>
      <p class="small text-secondary mb-3">Lengkapi detail penawaran. Komoditas, satuan, dan stok otomatis mengacu pada catatan panen terpilih.</p>

      <div class="p-3 rounded-3 bg-success-subtle border border-success-subtle mb-4" id="selectedSummary">
        <div class="d-flex justify-content-between flex-wrap gap-2">
          <div>
            <div class="small text-success-emphasis">Hasil Panen Terpilih</div>
            <div class="fs-5 fw-bold text-primary" id="sumCommodity">-</div>
            <div class="small text-success-emphasis" id="sumMeta">-</div>
          </div>
          <div class="text-sm-end">
            <div class="small text-success-emphasis">Sisa Stok Tersedia</div>
            <div class="fs-5 fw-bold text-primary" id="sumRemaining">-</div>
          </div>
        </div>
      </div>

      <form action="<?= base_url('petani/pasar/store') ?>" method="post" enctype="multipart/form-data" id="listingForm">
        <?= csrf_field() ?>
        <input type="hidden" name="harvest_record_id" id="inputRecordId" value="<?= esc(old('harvest_record_id')) ?>">

        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label small fw-semibold">Judul Penawaran (Opsional)</label>
            <input type="text" name="title" id="inputTitle" class="form-control" value="<?= esc(old('title')) ?>" placeholder="Otomatis dari komoditas jika dikosongkan">
          </div>

          <div class="col-md-6">
            <label class="form-label small fw-semibold">Lokasi Penjualan</label>
            <input type="text" name="location" id="inputLocation" class="form-control" value="<?= esc(old('location')) ?>" placeholder="Contoh: Gudang Desa Sukamaju">
          </div>

          <div class="col-md-6">
            <label class="form-label small fw-semibold">Jumlah yang Akan Dijual (<span class="unit-label">kg</span>) *</label>
            <input type="number" step="0.01" min="0.01" name="quantity_available" id="inputQty" class="form-control" value="<?= esc(old('quantity_available')) ?>" required>
            <div class="form-text" id="qtyHint">Maksimal sesuai sisa stok tersedia.</div>
          </div>

          <div class="col-md-6">
            <label class="form-label small fw-semibold">Harga Jual per <span class="unit-label">kg</span> (Rp) *</label>
            <input type="number" step="1" min="1" name="price_per_unit" id="inputPrice" class="form-control" value="<?= esc(old('price_per_unit')) ?>" required>
          </div>

          <div class="col-md-6">
            <label class="form-label small fw-semibold">Minimal Order (<span class="unit-label">kg</span>) *</label>
            <input type="number" step="0.01" min="0.01" name="min_order" id="inputMinOrder" class="form-control" value="<?= esc(old('min_order', '1')) ?>" required>
          </div>

          <div class="col-md-6">
            <label class="form-label small fw-semibold">Foto Produk Hasil Panen (JPG/PNG/WEBP, maks 2MB)</label>
            <input type="file" name="image_file" id="inputImage" class="form-control" accept=".jpg,.jpeg,.png,.webp">
            <img id="imagePreview" src="" alt="Preview" class="img-fluid rounded border mt-2" style="display:none; max-height:120px;">
          </div>

          <div class="col-12">
            <label class="form-label small fw-semibold">Deskripsi / Kondisi Hasil Panen</label>
            <textarea name="description" id="inputDesc" class="form-control" rows="3" placeholder="Jelaskan kualitas, kadar air, pengemasan, atau catatan panen..."><?= esc(old('description')) ?></textarea>
          </div>
        </div>

        <div class="alert alert-info d-flex justify-content-between align-items-center mt-4 mb-0">
          <div>
            <div class="small fw-semibold">Estimasi Nilai Penjualan</div>
            <div class="small" id="estFormula">0 x Rp 0</div>
          </div>
          <div class="fs-4 fw-bold" id="estTotal">Rp 0</div>
        </div>

        <div class="d-flex justify-content-end gap-2 mt-4">
          <a href="<?= base_url('petani/pasar') ?>" class="btn btn-outline-secondary">Batal</a>
          <button type="submit" class="btn btn-primary">Simpan sebagai Penawaran</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const formCard = document.getElementById('salesFormCard');
  const inputRecordId = document.getElementById('inputRecordId');
  const inputTitle = document.getElementById('inputTitle');
  const inputLocation = document.getElementById('inputLocation');
  const inputQty = document.getElementById('inputQty');
  const inputPrice = document.getElementById('inputPrice');
  const inputDesc = document.getElementById('inputDesc');
  const inputImage = document.getElementById('inputImage');
  const imagePreview = document.getElementById('imagePreview');

  const formatRupiah = (num) => 'Rp ' + Math.round(num).toLocaleString('id-ID');

  const updateEstimate = () => {
    const q = parseFloat(inputQty.value) || 0;
    const p = parseFloat(inputPrice.value) || 0;
    document.getElementById('estFormula').textContent = `${q.toLocaleString('id-ID')} × ${formatRupiah(p)}`;
    document.getElementById('estTotal').textContent = formatRupiah(q * p);
  };

  document.querySelectorAll('.select-record-btn').forEach((btn) => {
    btn.addEventListener('click', () => {
      const card = btn.closest('.hl-record-item');
      if (!card) return;

      document.querySelectorAll('.hl-record-item').forEach((c) => {
        c.classList.remove('border-success', 'bg-success-subtle');
      });
      card.classList.add('border-success', 'bg-success-subtle');

      const id = card.dataset.recordId;
      const commodity = card.dataset.commodity;
      const date = card.dataset.date;
      const farm = card.dataset.farm;
      const remaining = parseFloat(card.dataset.remaining) || 0;
      const unit = card.dataset.unit || 'kg';
      const location = card.dataset.location || '';
      const notes = card.dataset.notes || '';

      inputRecordId.value = id;
      if (!inputTitle.value) {
        inputTitle.value = `${commodity} - Panen ${date}`;
      }
      if (!inputLocation.value && location) {
        inputLocation.value = location;
      }
      if (!inputDesc.value && notes) {
        inputDesc.value = notes;
      }

      inputQty.max = remaining;
      if (!inputQty.value || parseFloat(inputQty.value) > remaining) {
        inputQty.value = remaining;
      }

      document.getElementById('sumCommodity').textContent = commodity;
      document.getElementById('sumMeta').textContent = `Panen: ${date} • Lahan: ${farm}`;
      document.getElementById('sumRemaining').textContent = `${remaining.toLocaleString('id-ID')} ${unit}`;
      document.getElementById('qtyHint').textContent = `Maksimal ${remaining.toLocaleString('id-ID')} ${unit}`;
      document.querySelectorAll('.unit-label').forEach((el) => { el.textContent = unit; });

      formCard.style.display = 'block';
      updateEstimate();
      formCard.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
  });

  inputQty.addEventListener('input', updateEstimate);
  inputPrice.addEventListener('input', updateEstimate);

  inputImage.addEventListener('change', () => {
    const file = inputImage.files && inputImage.files[0];
    if (!file) {
      imagePreview.style.display = 'none';
      return;
    }
    const reader = new FileReader();
    reader.onload = (e) => {
      imagePreview.src = e.target.result;
      imagePreview.style.display = 'block';
    };
    reader.readAsDataURL(file);
  });

  if (inputRecordId.value) {
    const preCard = document.querySelector(`.hl-record-item[data-record-id="${inputRecordId.value}"] .select-record-btn`);
    if (preCard && !preCard.disabled) {
      preCard.click();
    }
  }
});
</script>
<?= $this->endSection() ?>
