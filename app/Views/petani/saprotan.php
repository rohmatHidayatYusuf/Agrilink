<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="card" style="margin-bottom: 1.25rem;">
  <div class="card-body">
    <form action="<?= base_url('petani/saprotan') ?>" method="get" style="display: flex; gap: 0.75rem; flex-wrap: wrap;">
      <input type="text" name="q" class="form-control" style="max-width: 300px;" placeholder="Cari benih, pupuk, pestisida..." value="<?= esc($q ?? '') ?>">
      <select name="category" class="form-control" style="max-width: 180px;">
        <option value="">Semua Kategori</option>
        <?php foreach (['Benih', 'Pupuk', 'Pestisida', 'Alat'] as $cat): ?>
          <option value="<?= $cat ?>" <?= ($category ?? '') === $cat ? 'selected' : '' ?>><?= $cat ?></option>
        <?php endforeach; ?>
      </select>
      <button type="submit" class="btn btn-primary">Cari Produk</button>
    </form>
  </div>
</div>

<?php if (empty($products)): ?>
  <div class="card"><div class="card-body"><p style="color: var(--slate-500);">Tidak ada produk saprotan yang tersedia.</p></div></div>
<?php else: ?>
  <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 1rem;">
    <?php foreach ($products as $prod): ?>
      <div class="card">
        <div class="card-body">
          <span class="badge badge-secondary" style="margin-bottom: 0.5rem;"><?= esc($prod['category']) ?></span>
          <h4 style="margin: 0 0 0.25rem 0; color: var(--slate-900);"><?= esc($prod['name']) ?></h4>
          <p style="font-size: 0.8rem; color: var(--slate-500); margin-bottom: 0.75rem;">Supplier: <?= esc($prod['supplier_name']) ?></p>
          <div style="font-size: 1.1rem; font-weight: 700; color: var(--primary-700); margin-bottom: 0.35rem;">
            Rp <?= number_format((float) $prod['price'], 0, ',', '.') ?> <span style="font-size: 0.8rem; font-weight: 400;">/ <?= esc($prod['unit']) ?></span>
          </div>
          <div style="font-size: 0.8rem; color: var(--slate-600); margin-bottom: 1rem;">
            Stok tersedia: <strong><?= esc($prod['stock']) ?> <?= esc($prod['unit']) ?></strong>
          </div>

          <form action="<?= base_url('petani/saprotan/order') ?>" method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="product_id" value="<?= esc($prod['id']) ?>">
            <select name="estimate_id" class="form-control" style="margin-bottom: 0.5rem; font-size: 0.8rem;">
              <option value="">-- Alokasi Lahan / Estimasi (Opsional) --</option>
              <?php foreach ($estimates ?? [] as $est): ?>
                <option value="<?= esc($est['id']) ?>"><?= esc($est['farm_name']) ?> — <?= esc($est['commodity']) ?></option>
              <?php endforeach; ?>
            </select>
            <div style="display: flex; gap: 0.5rem; margin-bottom: 0.5rem;">
              <input type="number" step="0.01" min="0.01" max="<?= esc($prod['stock']) ?>" name="quantity" class="form-control" placeholder="Jumlah" required>
            </div>
            <input type="text" name="shipping_address" class="form-control" placeholder="Alamat pengiriman" style="margin-bottom: 0.5rem;" required>
            <button type="submit" class="btn btn-primary btn-sm" style="width: 100%; justify-content: center;">Pesan Sekarang</button>
          </form>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>
<?= $this->endSection() ?>
