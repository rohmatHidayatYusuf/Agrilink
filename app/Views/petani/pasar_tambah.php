<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<style>
  .hl-wrap { max-width: 1120px; margin: 0 auto; display: grid; gap: 20px; }
  .hl-card { background: #fff; border: 1px solid #e5e7eb; border-radius: 12px; padding: 20px; }
  .hl-section-title { margin: 0 0 6px; font-size: 18px; font-weight: 700; color: #111827; }
  .hl-section-sub { margin: 0 0 16px; font-size: 13px; color: #6b7280; }
  .hl-record-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 14px; }
  .hl-record-item { border: 2px solid #e5e7eb; border-radius: 10px; padding: 14px; background: #fff; transition: border-color .15s, background .15s; display: flex; flex-direction: column; justify-content: space-between; gap: 12px; }
  .hl-record-item.selected { border-color: #15803d; background: #f0fdf4; }
  .hl-record-item.disabled { opacity: 0.6; background: #f9fafb; }
  .hl-record-head { display: flex; justify-content: space-between; align-items: flex-start; gap: 8px; }
  .hl-commodity { font-size: 16px; font-weight: 700; color: #111827; margin: 0; }
  .hl-badge { font-size: 11px; font-weight: 600; padding: 3px 8px; border-radius: 999px; background: #dcfce7; color: #166534; white-space: nowrap; }
  .hl-badge.empty { background: #fee2e2; color: #991b1b; }
  .hl-meta { font-size: 12px; color: #4b5563; display: grid; gap: 4px; margin-top: 8px; }
  .hl-stats { display: grid; grid-template-columns: repeat(3, 1fr); gap: 6px; background: #f9fafb; border-radius: 8px; padding: 8px; font-size: 11px; text-align: center; }
  .hl-stats strong { display: block; font-size: 13px; color: #111827; }
  .hl-form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
  .hl-summary-box { background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 10px; padding: 14px; margin-bottom: 16px; }
  .hl-est-box { background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 10px; padding: 14px; display: flex; justify-content: space-between; align-items: center; }
  @media (max-width: 768px) {
    .hl-form-grid { grid-template-columns: 1fr; }
  }
</style>

<div class="hl-wrap">
  <?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
  <?php endif; ?>
  <?php if (session()->getFlashdata('errors')): ?>
    <div class="alert alert-danger">
      <ul style="margin:0;padding-left:18px;">
        <?php foreach (session()->getFlashdata('errors') as $err): ?>
          <li><?= esc($err) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <!-- Bagian 1: Pilih Hasil Panen -->
  <div class="hl-card">
    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;margin-bottom:12px;">
      <div>
        <h3 class="hl-section-title">Bagian 1 – Pilih Hasil Panen</h3>
        <p class="hl-section-sub" style="margin:0;">Pilih catatan panen milik Anda yang masih memiliki sisa stok untuk ditawarkan di marketplace.</p>
      </div>
      <a href="<?= base_url('petani/pasar') ?>" class="btn btn-secondary">Kembali ke Pasar</a>
    </div>

    <?php if (empty($records)): ?>
      <div style="text-align:center;padding:30px;color:#6b7280;border:1px dashed #d1d5db;border-radius:10px;">
        Belum ada catatan hasil panen. Silakan catat hasil panen terlebih dahulu di menu <strong>Pencatatan Panen</strong>.
      </div>
    <?php else: ?>
      <div class="hl-record-grid" id="recordGrid">
        <?php foreach ($records as $rec): ?>
          <?php $hasStock = (float) $rec['remaining_qty'] > 0; ?>
          <div class="hl-record-item <?= $hasStock ? '' : 'disabled' ?>"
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
            <div>
              <div class="hl-record-head">
                <h4 class="hl-commodity"><?= esc($rec['commodity']) ?></h4>
                <span class="hl-badge <?= $hasStock ? '' : 'empty' ?>">
                  <?= $hasStock ? 'Tersedia' : 'Stok Habis' ?>
                </span>
              </div>
              <div class="hl-meta">
                <div>Tanggal Panen: <strong><?= esc(date('d M Y', strtotime($rec['harvest_date']))) ?></strong></div>
                <div>Lahan / Rencana: <strong><?= esc($rec['farm_name'] ?: ($rec['plan_commodity'] ?: '-')) ?></strong></div>
                <?php if (! empty($rec['quality_notes'])): ?>
                  <div>Catatan: <?= esc($rec['quality_notes']) ?></div>
                <?php endif; ?>
              </div>
            </div>

            <div>
              <div class="hl-stats">
                <div>
                  <span>Total Panen</span>
                  <strong><?= number_format((float) $rec['quantity'], 2, ',', '.') ?> <?= esc($rec['unit']) ?></strong>
                </div>
                <div>
                  <span>Ditawarkan</span>
                  <strong><?= number_format((float) $rec['allocated_qty'], 2, ',', '.') ?> <?= esc($rec['unit']) ?></strong>
                </div>
                <div>
                  <span>Sisa Stok</span>
                  <strong style="color:<?= $hasStock ? '#15803d' : '#dc2626' ?>;"><?= number_format((float) $rec['remaining_qty'], 2, ',', '.') ?> <?= esc($rec['unit']) ?></strong>
                </div>
              </div>
              <button type="button"
                      class="btn btn-primary select-record-btn"
                      style="width:100%;margin-top:10px;background:#15803d;border-color:#15803d;"
                      <?= $hasStock ? '' : 'disabled' ?>>
                <?= $hasStock ? 'Pilih Hasil Panen' : 'Stok Tidak Tersedia' ?>
              </button>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>

  <!-- Bagian 2: Informasi Penjualan -->
  <div class="hl-card" id="salesFormCard" style="display:none;">
    <h3 class="hl-section-title">Bagian 2 – Informasi Penjualan</h3>
    <p class="hl-section-sub">Lengkapi detail penawaran. Komoditas, satuan, dan stok otomatis mengacu pada catatan panen terpilih.</p>

    <div class="hl-summary-box" id="selectedSummary">
      <div style="display:flex;justify-content:space-between;flex-wrap:wrap;gap:10px;">
        <div>
          <div style="font-size:12px;color:#166534;">Hasil Panen Terpilih</div>
          <div style="font-size:18px;font-weight:800;color:#15803d;" id="sumCommodity">-</div>
          <div style="font-size:12px;color:#166534;" id="sumMeta">-</div>
        </div>
        <div style="text-align:right;">
          <div style="font-size:12px;color:#166534;">Sisa Stok Tersedia</div>
          <div style="font-size:20px;font-weight:800;color:#15803d;" id="sumRemaining">-</div>
        </div>
      </div>
    </div>

    <form action="<?= base_url('petani/pasar/store') ?>" method="post" enctype="multipart/form-data" id="listingForm">
      <?= csrf_field() ?>
      <input type="hidden" name="harvest_record_id" id="inputRecordId" value="<?= esc(old('harvest_record_id')) ?>">

      <div class="hl-form-grid">
        <div class="form-group">
          <label class="form-label">Judul Penawaran (Opsional)</label>
          <input type="text" name="title" id="inputTitle" class="form-control" value="<?= esc(old('title')) ?>" placeholder="Otomatis dari komoditas jika dikosongkan">
        </div>

        <div class="form-group">
          <label class="form-label">Lokasi Penjualan</label>
          <input type="text" name="location" id="inputLocation" class="form-control" value="<?= esc(old('location')) ?>" placeholder="Contoh: Gudang Desa Sukamaju">
        </div>

        <div class="form-group">
          <label class="form-label">Jumlah yang Akan Dijual (<span class="unit-label">kg</span>) *</label>
          <input type="number" step="0.01" min="0.01" name="quantity_available" id="inputQty" class="form-control" value="<?= esc(old('quantity_available')) ?>" required>
          <small style="color:#6b7280;" id="qtyHint">Maksimal sesuai sisa stok tersedia.</small>
        </div>

        <div class="form-group">
          <label class="form-label">Harga Jual per <span class="unit-label">kg</span> (Rp) *</label>
          <input type="number" step="100" min="1" name="price_per_unit" id="inputPrice" class="form-control" value="<?= esc(old('price_per_unit')) ?>" required>
        </div>

        <div class="form-group">
          <label class="form-label">Minimal Order (<span class="unit-label">kg</span>) *</label>
          <input type="number" step="0.01" min="0.01" name="min_order" id="inputMinOrder" class="form-control" value="<?= esc(old('min_order', '1')) ?>" required>
        </div>

        <div class="form-group">
          <label class="form-label">Foto Produk Hasil Panen (JPG/PNG/WEBP, maks 2MB)</label>
          <input type="file" name="image_file" id="inputImage" class="form-control" accept=".jpg,.jpeg,.png,.webp">
          <img id="imagePreview" src="" alt="Preview" style="display:none;margin-top:8px;max-height:120px;border-radius:8px;border:1px solid #e5e7eb;">
        </div>
      </div>

      <div class="form-group" style="margin-top:14px;">
        <label class="form-label">Deskripsi / Kondisi Hasil Panen</label>
        <textarea name="description" id="inputDesc" class="form-control" rows="3" placeholder="Jelaskan kualitas, kadar air, pengemasan, atau catatan panen..."><?= esc(old('description')) ?></textarea>
      </div>

      <div class="hl-est-box" style="margin-top:16px;">
        <div>
          <div style="font-size:12px;color:#1e40af;">Estimasi Nilai Penjualan</div>
          <div style="font-size:12px;color:#3b82f6;" id="estFormula">0 x Rp 0</div>
        </div>
        <div style="font-size:22px;font-weight:800;color:#1e3a8a;" id="estTotal">Rp 0</div>
      </div>

      <div style="display:flex;justify-content:flex-end;gap:10px;margin-top:18px;">
        <a href="<?= base_url('petani/pasar') ?>" class="btn btn-secondary">Batal</a>
        <button type="submit" class="btn btn-primary" style="background:#15803d;border-color:#15803d;">Simpan sebagai Penawaran</button>
      </div>
    </form>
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

  let maxRemaining = 0;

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

      document.querySelectorAll('.hl-record-item').forEach((c) => c.classList.remove('selected'));
      card.classList.add('selected');

      const id = card.dataset.recordId;
      const commodity = card.dataset.commodity;
      const date = card.dataset.date;
      const farm = card.dataset.farm;
      const remaining = parseFloat(card.dataset.remaining) || 0;
      const unit = card.dataset.unit || 'kg';
      const location = card.dataset.location || '';
      const notes = card.dataset.notes || '';

      maxRemaining = remaining;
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

  // Restore selection if redirected back with validation error
  if (inputRecordId.value) {
    const preCard = document.querySelector(`.hl-record-item[data-record-id="${inputRecordId.value}"] .select-record-btn`);
    if (preCard && !preCard.disabled) {
      preCard.click();
    }
  }
});
</script>
<?= $this->endSection() ?>
