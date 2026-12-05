<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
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
    <div class="card" style="margin-bottom: 1.25rem;">
      <div class="card-header">
        <div>
          <h3><?= esc($est['farm_name']) ?> — <?= esc($est['commodity']) ?></h3>
          <span style="font-size: 0.8rem; color: var(--slate-500);"><?= esc($est['notes'] ?: 'Tanpa catatan') ?></span>
        </div>
        <div style="text-align: right;">
          <div style="font-size: 0.75rem; color: var(--slate-500);">Total Estimasi Modal</div>
          <div style="font-size: 1.15rem; font-weight: 700; color: var(--primary-700);">
            Rp <?= number_format((float) $est['total_estimated_cost'], 0, ',', '.') ?>
          </div>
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
                <th>Subtotal</th>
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
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>

        <form action="<?= base_url('petani/estimasi/' . $est['id'] . '/item') ?>" method="post" style="display: grid; grid-template-columns: 2fr 1fr 1fr 1fr 1.5fr auto; gap: 0.5rem; align-items: end;">
          <?= csrf_field() ?>
          <div>
            <label class="form-label" style="font-size: 0.75rem;">Tambah Item</label>
            <input type="text" name="item_name" class="form-control" placeholder="Nama kebutuhan" required>
          </div>
          <div>
            <label class="form-label" style="font-size: 0.75rem;">Kategori</label>
            <select name="category" class="form-control">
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
            <input type="text" name="unit" class="form-control" value="kg" required>
          </div>
          <div>
            <label class="form-label" style="font-size: 0.75rem;">Harga Satuan (Rp)</label>
            <input type="number" step="100" min="0" name="estimated_unit_price" class="form-control" required>
          </div>
          <button type="submit" class="btn btn-outline btn-sm">+ Tambah</button>
        </form>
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
    <form action="<?= base_url('petani/estimasi/store') ?>" method="post">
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
          <label class="form-label">Item Kebutuhan Pertama</label>
          <input type="text" name="item_name" class="form-control" placeholder="contoh: Benih Padi Unggul" required>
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
            <label class="form-label">Jumlah</label>
            <input type="number" step="0.01" min="0.01" name="quantity" class="form-control" required>
          </div>
          <div class="form-group">
            <label class="form-label">Harga Satuan (Rp)</label>
            <input type="number" step="100" min="0" name="estimated_unit_price" class="form-control" required>
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Catatan (opsional)</label>
          <input type="text" name="notes" class="form-control">
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline" data-modal-close>Batal</button>
        <button type="submit" class="btn btn-primary">Simpan Estimasi</button>
      </div>
    </form>
  </div>
</div>
<?= $this->endSection() ?>
