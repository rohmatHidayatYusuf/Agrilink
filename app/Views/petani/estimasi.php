<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<!-- EST-06: Perbandingan Estimasi vs Pengeluaran Aktual -->
<div class="stats-grid" style="margin-bottom: 1.5rem;">
  <div class="metric-card">
    <div class="metric-header">
      <span class="metric-label">Total Riwayat Estimasi</span>
      <span class="tag-estimate">ESTIMASI</span>
    </div>
    <?php
      $totalAllEstimates = array_sum(array_map(static fn ($e) => (float) $e['total_estimated_cost'], $estimates));
    ?>
    <div class="metric-value">Rp <?= number_format($totalAllEstimates, 0, ',', '.') ?></div>
    <div class="metric-sub"><?= count($estimates) ?> dokumen estimasi tersimpan</div>
  </div>

  <div class="metric-card">
    <div class="metric-header">
      <span class="metric-label">Pengeluaran Aktual Saprotan</span>
      <span class="badge badge-success">AKTUAL</span>
    </div>
    <div class="metric-value">Rp <?= number_format((float) $actualSpending, 0, ',', '.') ?></div>
    <div class="metric-sub">Berdasarkan pesanan saprotan aktif/selesai</div>
  </div>
</div>

<div style="margin-bottom: 1.25rem;">
  <button type="button" class="btn btn-primary" data-modal-open="modalTambahEstimasi">+ Buat Estimasi Modal Baru</button>
</div>

<?php if (empty($estimates)): ?>
  <div class="card">
    <div class="card-body">
      <p style="color: var(--slate-500);">Belum ada estimasi modal. Buat estimasi dari rencana penanaman Anda.</p>
    </div>
  </div>
<?php else: ?>
  <?php foreach ($estimates as $est): ?>
    <?php $isDraft = ($est['status'] === 'draft'); ?>
    <div class="card" style="margin-bottom: 1.25rem;">
      <div class="card-header">
        <div style="margin-bottom: 1rem;">
          <div style="display: flex; align-items: center; gap: 0.5rem;">
            <h3 style="margin: 0;"><?= esc($est['farm_name']) ?> — <?= esc($est['commodity']) ?></h3>
          </div>
          <span style="font-size: 0.8rem; color: var(--slate-500);"><?= esc($est['notes'] ?: 'Tanpa catatan') ?></span>
        </div>
        <div style="text-align: left; display: flex; align-items: center; gap: 1rem;">
          <div>
            <div style="font-size: 0.75rem; color: var(--slate-500);">Total Estimasi Modal</div>
            <div style="font-size: 1.15rem; font-weight: 700; color: var(--primary-700);">
              Rp <?= number_format((float) $est['total_estimated_cost'], 0, ',', '.') ?>
            </div>
          </div>
          <?php if ($isDraft): ?>
            <form action="<?= base_url('petani/estimasi/' . $est['id'] . '/finalize') ?>" method="post">
              <?= csrf_field() ?>
              <button type="submit" class="btn btn-primary btn-sm" onclick="return confirm('Kunci estimasi ini? Setelah dikunci tidak dapat diubah lagi.')">Kunci Estimasi</button>
            </form>
          <?php endif; ?>
        </div>
      </div>
      <div class="card-body">
        <div class="table-responsive" style="margin-bottom: 1rem;">
          <table class="data-table">
            <thead>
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
                  <td><span class="badge badge-secondary"><?= esc($item['category']) ?></span></td>
                  <td><?= esc($item['quantity']) ?> <?= esc($item['unit']) ?></td>
                  <td>Rp <?= number_format((float) $item['estimated_unit_price'], 0, ',', '.') ?></td>
                  <td><strong>Rp <?= number_format((float) $item['subtotal'], 0, ',', '.') ?></strong></td>
                  <td>
                    <?php if (! empty($item['product_id']) && ! empty($item['linked_product_name'])): ?>
                      <a href="<?= base_url('petani/saprotan?q=' . urlencode($item['linked_product_name'])) ?>" class="badge badge-info" style="text-decoration: none;">
                        <?= esc($item['linked_product_name']) ?>
                      </a>
                    <?php else: ?>
                      <span style="font-size: 0.8rem; color: var(--slate-400);">Manual</span>
                    <?php endif; ?>
                  </td>
                  <?php if (! $isDraft): ?>
                    <td>
                      <?php if (! empty($item['purchased'])): ?>
                        <span class="badge badge-success">
                          <?= esc($item['purchased']['total_qty']) ?> <?= esc($item['purchased']['unit']) ?>
                          (Rp <?= number_format((float) $item['purchased']['total_spent'], 0, ',', '.') ?>)
                        </span>
                      <?php else: ?>
                        <span style="font-size: 0.8rem; color: var(--slate-400);">-</span>
                      <?php endif; ?>
                    </td>
                    <td>
                      <?php if (empty($item['product_id'])): ?>
                        <form action="<?= base_url('petani/estimasi/' . $est['id'] . '/item/' . $item['id'] . '/actual') ?>" method="post" style="display: flex; gap: 0.35rem; align-items: center;">
                          <?= csrf_field() ?>
                          <input type="number" step="100" min="0" name="actual_cost" class="form-control" style="width: 120px; padding: 0.25rem 0.5rem; font-size: 0.8rem;" placeholder="Rp aktual" value="<?= esc($item['actual_cost'] ?? '') ?>">
                          <button type="submit" class="btn btn-outline btn-sm">Simpan</button>
                        </form>
                      <?php else: ?>
                        <span style="font-size: 0.8rem; color: var(--slate-400);">Otomatis dari Marketplace</span>
                      <?php endif; ?>
                    </td>
                  <?php endif; ?>
                  <?php if ($isDraft): ?>
                    <td>
                      <form action="<?= base_url('petani/estimasi/' . $est['id'] . '/item/' . $item['id'] . '/delete') ?>" method="post" style="display:inline;">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-outline btn-sm" onclick="return confirm('Hapus item ini?')">Hapus</button>
                      </form>
                    </td>
                  <?php endif; ?>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>

        <?php if ($isDraft): ?>
          <form action="<?= base_url('petani/estimasi/' . $est['id'] . '/item') ?>" method="post" class="est-add-item-form" style="display: grid; grid-template-columns: 1.5fr 1.5fr 1fr 0.8fr 0.8fr 1.2fr auto; gap: 0.5rem; align-items: end;">
            <?= csrf_field() ?>
            <div>
              <label class="form-label" style="font-size: 0.75rem;">Hubungkan Produk (Opsional)</label>
              <select name="product_id" class="form-control est-product-select">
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
            <div>
              <label class="form-label" style="font-size: 0.75rem;">Nama Item</label>
              <input type="text" name="item_name" class="form-control est-item-name" placeholder="Nama kebutuhan" required>
            </div>
            <div>
              <label class="form-label" style="font-size: 0.75rem;">Kategori</label>
              <select name="category" class="form-control est-item-category">
                <option value="Benih">Benih</option>
                <option value="Pupuk">Pupuk</option>
                <option value="Pestisida">Pestisida</option>
                <option value="Alat">Alat</option>
              </select>
            </div>
            <div>
              <label class="form-label" style="font-size: 0.75rem;">Jumlah</label>
              <input type="number" step="0.01" min="0.01" name="quantity" class="form-control" required>
            </div>
            <div>
              <label class="form-label" style="font-size: 0.75rem;">Satuan</label>
              <input type="text" name="unit" class="form-control est-item-unit" value="kg" required>
            </div>
            <div>
              <label class="form-label" style="font-size: 0.75rem;">Harga Satuan (Rp)</label>
              <input type="number" step="100" min="0" name="estimated_unit_price" class="form-control est-item-price" required>
            </div>
            <button type="submit" class="btn btn-outline btn-sm">+ Tambah</button>
          </form>
        <?php endif; ?>
      </div>
    </div>
  <?php endforeach; ?>
<?php endif; ?>

<div class="modal-overlay" id="modalTambahEstimasi">
  <div class="modal-content">
    <div class="modal-header">
      <h3>Buat Estimasi Modal</h3>
      <button type="button" class="modal-close" data-modal-close>&times;</button>
    </div>
    <form action="<?= base_url('petani/estimasi/store') ?>" method="post" class="est-add-item-form">
      <?= csrf_field() ?>
      <div class="modal-body">
        <div class="form-group" style="margin-bottom: 0.85rem;">
          <label class="form-label">Rencana Penanaman</label>
          <select name="farm_plan_id" class="form-control" required>
            <?php foreach ($plans as $plan): ?>
              <option value="<?= esc($plan['id']) ?>"><?= esc($plan['farm_name']) ?> — <?= esc($plan['commodity']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group" style="margin-bottom: 0.85rem;">
          <label class="form-label">Hubungkan Produk Marketplace (Opsional)</label>
          <select name="product_id" class="form-control est-product-select">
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
        <div class="form-group" style="margin-bottom: 0.85rem;">
          <label class="form-label">Item Kebutuhan Pertama</label>
          <input type="text" name="item_name" class="form-control est-item-name" placeholder="contoh: Benih Padi Unggul" required>
        </div>
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem; margin-bottom: 0.85rem;">
          <div class="form-group">
            <label class="form-label">Kategori</label>
            <select name="category" class="form-control est-item-category">
              <option value="Benih">Benih</option>
              <option value="Pupuk">Pupuk</option>
              <option value="Pestisida">Pestisida</option>
              <option value="Alat">Alat</option>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Satuan</label>
            <input type="text" name="unit" class="form-control est-item-unit" value="kg" required>
          </div>
        </div>
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem; margin-bottom: 0.85rem;">
          <div class="form-group">
            <label class="form-label">Jumlah</label>
            <input type="number" step="0.01" min="0.01" name="quantity" class="form-control" required>
          </div>
          <div class="form-group">
            <label class="form-label">Harga Satuan (Rp)</label>
            <input type="number" step="100" min="0" name="estimated_unit_price" class="form-control est-item-price" required>
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Catatan (opsional)</label>
          <input type="text" name="notes" class="form-control">
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline" data-modal-close>Batal</button>
        <button type="submit" class="btn btn-primary">Simpan Estimasi (Draft)</button>
      </div>
    </form>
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
