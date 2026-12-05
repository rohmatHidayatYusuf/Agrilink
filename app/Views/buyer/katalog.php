<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="card" style="margin-bottom: 1.25rem;">
  <div class="card-body">
    <form action="<?= base_url('buyer/katalog') ?>" method="get" style="display: flex; gap: 0.75rem; flex-wrap: wrap;">
      <input type="text" name="q" class="form-control" style="max-width: 340px;" placeholder="Cari komoditas atau judul penawaran..." value="<?= esc($q ?? '') ?>">
      <button type="submit" class="btn btn-primary">Cari Hasil Tani</button>
    </form>
  </div>
</div>

<?php if (empty($listings)): ?>
  <div class="card"><div class="card-body"><p style="color: var(--slate-500);">Belum ada hasil panen yang tersedia saat ini.</p></div></div>
<?php else: ?>
  <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(290px, 1fr)); gap: 1rem;">
    <?php foreach ($listings as $item): ?>
      <div class="card">
        <div class="card-body">
          <span class="badge badge-success" style="margin-bottom: 0.5rem;"><?= esc($item['commodity']) ?></span>
          <h4 style="margin: 0 0 0.25rem 0; color: var(--slate-900);"><?= esc($item['title']) ?></h4>
          <p style="font-size: 0.8rem; color: var(--slate-500); margin-bottom: 0.75rem;">Penjual: <?= esc($item['seller_name']) ?></p>
          <div style="font-size: 1.1rem; font-weight: 700; color: var(--primary-700); margin-bottom: 0.35rem;">
            Rp <?= number_format((float) $item['price_per_unit'], 0, ',', '.') ?> <span style="font-size: 0.8rem; font-weight: 400;">/ <?= esc($item['unit']) ?></span>
          </div>
          <div style="font-size: 0.8rem; color: var(--slate-600); margin-bottom: 1rem;">
            Tersedia: <strong><?= esc($item['quantity_available']) ?> <?= esc($item['unit']) ?></strong> (Min. <?= esc($item['min_order']) ?>)
          </div>

          <form action="<?= base_url('buyer/katalog/order') ?>" method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="harvest_listing_id" value="<?= esc($item['id']) ?>">
            <input type="number" step="0.01" min="<?= esc($item['min_order']) ?>" max="<?= esc($item['quantity_available']) ?>" name="quantity" class="form-control" placeholder="Jumlah (<?= esc($item['unit']) ?>)" style="margin-bottom: 0.5rem;" required>
            <input type="text" name="delivery_address" class="form-control" placeholder="Alamat pengiriman" style="margin-bottom: 0.5rem;" required>
            <button type="submit" class="btn btn-primary btn-sm" style="width: 100%; justify-content: center;">Pesan Hasil Tani</button>
          </form>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>
<?= $this->endSection() ?>
