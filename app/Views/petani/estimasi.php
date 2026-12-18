<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<!-- EST-06: Perbandingan Estimasi vs Pengeluaran Aktual -->
<div class="row g-3 mb-4">
  <div class="col-md-6">
    <div class="metric-card">
      <div class="d-flex justify-content-between align-items-center">
        <span class="metric-label">Total Riwayat Estimasi</span>
        <span class="tag-estimate">ESTIMASI</span>
      </div>
      <?php
        $totalAllEstimates = array_sum(array_map(static fn ($e) => (float) $e['total_estimated_cost'], $estimates));
      ?>
      <div class="metric-value">Rp <?= number_format($totalAllEstimates, 0, ',', '.') ?></div>
      <div class="metric-sub"><?= count($estimates) ?> dokumen estimasi tersimpan</div>
    </div>
  </div>

  <div class="col-md-6">
    <div class="metric-card">
      <div class="d-flex justify-content-between align-items-center">
        <span class="metric-label">Pengeluaran Aktual Saprotan</span>
        <span class="badge text-bg-success">AKTUAL</span>
      </div>
      <div class="metric-value">Rp <?= number_format((float) $actualSpending, 0, ',', '.') ?></div>
      <div class="metric-sub">Berdasarkan pesanan saprotan aktif/selesai</div>
    </div>
  </div>
</div>

<div class="mb-3">
  <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambahEstimasi">
    <i class="bi bi-plus-lg me-1"></i> Buat Estimasi Modal Baru
  </button>
</div>

<?php if (empty($estimates)): ?>
  <div class="card border shadow-sm">
    <div class="card-body">
      <p class="text-secondary small mb-0">Belum ada estimasi modal. Buat estimasi dari rencana penanaman Anda.</p>
    </div>
  </div>
<?php else: ?>
  <?php foreach ($estimates as $est): ?>
    <?php $isDraft = ($est['status'] === 'draft'); ?>
    <div class="card border shadow-sm mb-4">
      <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
          <h3 class="h6 fw-bold mb-1"><?= esc($est['farm_name']) ?> — <?= esc($est['commodity']) ?></h3>
          <span class="small text-secondary"><?= esc($est['notes'] ?: 'Tanpa catatan') ?></span>
        </div>
        <div class="d-flex align-items-center gap-3">
          <div>
            <div class="text-secondary" style="font-size: 0.75rem;">Total Estimasi Modal</div>
            <div class="fs-5 fw-bold text-primary">
              Rp <?= number_format((float) $est['total_estimated_cost'], 0, ',', '.') ?>
            </div>
          </div>
          <?php if ($isDraft): ?>
            <form action="<?= base_url('petani/estimasi/' . $est['id'] . '/finalize') ?>" method="post">
              <?= csrf_field() ?>
              <button type="submit" class="btn btn-primary btn-sm" onclick="return confirm('Kunci estimasi ini? Setelah dikunci tidak dapat diubah lagi.')">
                <i class="bi bi-lock me-1"></i> Kunci Estimasi
              </button>
            </form>
          <?php endif; ?>
        </div>
      </div>

      <div class="card-body">
        <div class="table-responsive mb-3">
          <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
              <tr>
                <th>Kebutuhan</th>
                <th>Kategori</th>
                <th>Jumlah</th>
                <th>Harga Satuan</th>
                <th>Subtotal Estimasi</th>
                <th>Produk Marketplace</th>
                <?php if (! $isDraft): ?>
                  <th>Dibeli di Marketplace</th>
                  <th>Pengeluaran Aktual (Manual)</th>
                <?php endif; ?>
                <?php if ($isDraft): ?><th>Aksi</th><?php endif; ?>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($est['items'] as $item): ?>
                <tr>
                  <td><strong><?= esc($item['item_name']) ?></strong></td>
                  <td><span class="badge text-bg-secondary"><?= esc($item['category']) ?></span></td>
                  <td><?= esc($item['quantity']) ?> <?= esc($item['unit']) ?></td>
                  <td>Rp <?= number_format((float) $item['estimated_unit_price'], 0, ',', '.') ?></td>
                  <td><strong>Rp <?= number_format((float) $item['subtotal'], 0, ',', '.') ?></strong></td>
                  <td>
                    <?php if (! empty($item['product_id']) && ! empty($item['linked_product_name'])): ?>
                      <a href="<?= base_url('petani/saprotan?q=' . urlencode($item['linked_product_name'])) ?>" class="badge text-bg-info text-decoration-none">
                        <?= esc($item['linked_product_name']) ?>
                      </a>
                    <?php else: ?>
                      <span class="small text-secondary">Manual</span>
                    <?php endif; ?>
                  </td>
                  <?php if (! $isDraft): ?>
                    <td>
                      <?php if (! empty($item['purchased'])): ?>
                        <span class="badge text-bg-success">
                          <?= esc($item['purchased']['total_qty']) ?> <?= esc($item['purchased']['unit']) ?>
                          (Rp <?= number_format((float) $item['purchased']['total_spent'], 0, ',', '.') ?>)
                        </span>
                      <?php else: ?>
                        <span class="small text-secondary">-</span>
                      <?php endif; ?>
                    </td>
                    <td>
                      <?php if (empty($item['product_id'])): ?>
                        <form action="<?= base_url('petani/estimasi/' . $est['id'] . '/item/' . $item['id'] . '/actual') ?>" method="post" class="d-flex gap-1 align-items-center">
                          <?= csrf_field() ?>
                          <input type="number" step="100" min="0" name="actual_cost" class="form-control form-control-sm" style="width: 120px;" placeholder="Rp aktual" value="<?= esc($item['actual_cost'] ?? '') ?>">
                          <button type="submit" class="btn btn-outline-primary btn-sm">Simpan</button>
                        </form>
                      <?php else: ?>
                        <span class="small text-secondary">Otomatis dari Marketplace</span>
                      <?php endif; ?>
                    </td>
                  <?php endif; ?>
                  <?php if ($isDraft): ?>
                    <td>
                      <form action="<?= base_url('petani/estimasi/' . $est['id'] . '/item/' . $item['id'] . '/delete') ?>" method="post" class="d-inline">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-outline-danger btn-sm" onclick="return confirm('Hapus item ini?')">Hapus</button>
                      </form>
                    </td>
                  <?php endif; ?>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>

        <?php if ($isDraft): ?>
          <form action="<?= base_url('petani/estimasi/' . $est['id'] . '/item') ?>" method="post" class="est-add-item-form row g-2 align-items-end pt-3 border-top">
            <?= csrf_field() ?>
            <div class="col-md-3">
              <label class="form-label small fw-semibold mb-1">Hubungkan Produk (Opsional)</label>
              <select name="product_id" class="form-select form-select-sm est-product-select">
                <option value="">-- Input Manual --</option>
                <?php foreach ($marketplaceProducts as $mp): ?>
                  <option value="<?= esc($mp['id']) ?>"
                          data-name="<?= esc($mp['name']) ?>"
                          data-category="<?= esc($mp['category']) ?>"
                          data-unit="<?= esc($mp['unit']) ?>"
                          data-price="<?= esc($mp['price']) ?>">
                    <?= esc($mp['name']) ?> (Rp <?= number_format((float) $mp['price'], 0, ',', '.') ?>/<?= esc($mp['unit']) ?>)
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label small fw-semibold mb-1">Nama Item</label>
              <input type="text" name="item_name" class="form-control form-control-sm est-item-name" placeholder="Nama kebutuhan" required>
            </div>
            <div class="col-6 col-md-2">
              <label class="form-label small fw-semibold mb-1">Kategori</label>
              <select name="category" class="form-select form-select-sm est-item-category">
                <option value="Benih">Benih</option>
                <option value="Pupuk">Pupuk</option>
                <option value="Pestisida">Pestisida</option>
                <option value="Alat">Alat</option>
              </select>
            </div>
            <div class="col-6 col-md-1">
              <label class="form-label small fw-semibold mb-1">Jumlah</label>
              <input type="number" step="0.01" min="0.01" name="quantity" class="form-control form-control-sm" required>
            </div>
            <div class="col-4 col-md-1">
              <label class="form-label small fw-semibold mb-1">Satuan</label>
              <input type="text" name="unit" class="form-control form-control-sm est-item-unit" value="kg" required>
            </div>
            <div class="col-5 col-md-1">
              <label class="form-label small fw-semibold mb-1">Harga (Rp)</label>
              <input type="number" step="100" min="0" name="estimated_unit_price" class="form-control form-control-sm est-item-price" required>
            </div>
            <div class="col-3 col-md-1">
              <button type="submit" class="btn btn-outline-primary btn-sm w-100">+ Tambah</button>
            </div>
          </form>
        <?php endif; ?>
      </div>
    </div>
  <?php endforeach; ?>
<?php endif; ?>

<div class="modal fade" id="modalTambahEstimasi" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h3 class="modal-title h6 fw-bold">Buat Estimasi Modal</h3>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <form action="<?= base_url('petani/estimasi/store') ?>" method="post" class="est-add-item-form">
        <?= csrf_field() ?>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label small fw-semibold">Rencana Penanaman</label>
            <select name="farm_plan_id" class="form-select" required>
              <?php foreach ($plans as $plan): ?>
                <option value="<?= esc($plan['id']) ?>"><?= esc($plan['farm_name']) ?> — <?= esc($plan['commodity']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Hubungkan Produk Marketplace (Opsional)</label>
            <select name="product_id" class="form-select est-product-select">
              <option value="">-- Input Manual --</option>
              <?php foreach ($marketplaceProducts as $mp): ?>
                <option value="<?= esc($mp['id']) ?>"
                        data-name="<?= esc($mp['name']) ?>"
                        data-category="<?= esc($mp['category']) ?>"
                        data-unit="<?= esc($mp['unit']) ?>"
                        data-price="<?= esc($mp['price']) ?>">
                  <?= esc($mp['name']) ?> (Rp <?= number_format((float) $mp['price'], 0, ',', '.') ?>/<?= esc($mp['unit']) ?>)
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Item Kebutuhan Pertama</label>
            <input type="text" name="item_name" class="form-control est-item-name" placeholder="contoh: Benih Padi Unggul" required>
          </div>
          <div class="row g-2 mb-3">
            <div class="col-6">
              <label class="form-label small fw-semibold">Kategori</label>
              <select name="category" class="form-select est-item-category">
                <option value="Benih">Benih</option>
                <option value="Pupuk">Pupuk</option>
                <option value="Pestisida">Pestisida</option>
                <option value="Alat">Alat</option>
              </select>
            </div>
            <div class="col-6">
              <label class="form-label small fw-semibold">Satuan</label>
              <input type="text" name="unit" class="form-control est-item-unit" value="kg" required>
            </div>
          </div>
          <div class="row g-2 mb-3">
            <div class="col-6">
              <label class="form-label small fw-semibold">Jumlah</label>
              <input type="number" step="0.01" min="0.01" name="quantity" class="form-control" required>
            </div>
            <div class="col-6">
              <label class="form-label small fw-semibold">Harga Satuan (Rp)</label>
              <input type="number" step="100" min="0" name="estimated_unit_price" class="form-control est-item-price" required>
            </div>
          </div>
          <div>
            <label class="form-label small fw-semibold">Catatan (opsional)</label>
            <input type="text" name="notes" class="form-control">
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary">Simpan Estimasi (Draft)</button>
        </div>
      </form>
    </div>
  </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.querySelectorAll('.est-product-select').forEach((select) => {
  select.addEventListener('change', () => {
    const opt = select.options[select.selectedIndex];
    const form = select.closest('.est-add-item-form');
    if (!form || !opt || !opt.value) return;

    const nameInput = form.querySelector('.est-item-name');
    const catSelect = form.querySelector('.est-item-category');
    const unitInput = form.querySelector('.est-item-unit');
    const priceInput = form.querySelector('.est-item-price');

    if (nameInput) nameInput.value = opt.getAttribute('data-name') || '';
    if (catSelect) catSelect.value = opt.getAttribute('data-category') || 'Benih';
    if (unitInput) unitInput.value = opt.getAttribute('data-unit') || 'kg';
    if (priceInput) priceInput.value = opt.getAttribute('data-price') || '0';
  });
});
</script>
<?= $this->endSection() ?>
