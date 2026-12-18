<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
$q           = $q ?? '';
$commodity   = $commodity ?? '';
$sort        = $sort ?? 'terbaru';
$listings    = $listings ?? [];
$commodities = $commodities ?? [];
$cartCount   = (int) ($cartCount ?? 0);
?>

<!-- Marketplace Top Banner & Search -->
<div class="card border-0 shadow-sm mb-4 bg-primary text-white overflow-hidden">
  <div class="card-body p-3 p-md-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
      <div>
        <div class="small text-white-50 mb-1">Hasil Panen Segar Langsung dari Petani Terverifikasi</div>
        <h2 class="h5 fw-bold text-white mb-0">Katalog Hasil Tani AgriLink</h2>
      </div>

      <form action="<?= base_url('buyer/katalog') ?>" method="get" class="flex-grow-1" style="max-width: 480px;">
        <input type="hidden" name="commodity" value="<?= esc($commodity) ?>">
        <input type="hidden" name="sort" value="<?= esc($sort) ?>">
        <div class="input-group">
          <input
            type="text"
            name="q"
            class="form-control border-0"
            placeholder="Cari komoditas, judul penawaran, atau petani..."
            value="<?= esc($q) ?>"
          >
          <button type="submit" class="btn btn-light text-primary fw-semibold" aria-label="Cari">
            <i class="bi bi-search"></i>
          </button>
        </div>
      </form>

      <a href="<?= base_url('buyer/keranjang') ?>" class="btn btn-light text-primary fw-semibold d-inline-flex align-items-center gap-2">
        <i class="bi bi-cart3"></i>
        <span>Keranjang</span>
        <span class="badge text-bg-primary rounded-pill"><?= $cartCount ?></span>
      </a>
    </div>
  </div>
</div>

<!-- Filter & Sort Bar -->
<form action="<?= base_url('buyer/katalog') ?>" method="get" class="card border shadow-sm mb-4">
  <div class="card-body py-2 px-3 d-flex flex-wrap gap-3 align-items-center justify-content-between">
    <input type="hidden" name="q" value="<?= esc($q) ?>">
    <div class="d-flex flex-wrap gap-3 align-items-center">
      <div class="d-flex align-items-center gap-2">
        <label class="small fw-semibold text-secondary mb-0">Komoditas:</label>
        <select name="commodity" class="form-select form-select-sm" style="min-width: 160px;" onchange="this.form.submit()">
          <option value="">Semua Komoditas</option>
          <?php foreach ($commodities as $c): ?>
            <option value="<?= esc($c) ?>" <?= $commodity === $c ? 'selected' : '' ?>><?= esc($c) ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="d-flex align-items-center gap-2">
        <label class="small fw-semibold text-secondary mb-0">Urutkan:</label>
        <select name="sort" class="form-select form-select-sm" style="min-width: 160px;" onchange="this.form.submit()">
          <option value="terbaru" <?= $sort === 'terbaru' ? 'selected' : '' ?>>Produk Terbaru</option>
          <option value="termurah" <?= $sort === 'termurah' ? 'selected' : '' ?>>Harga Termurah</option>
          <option value="termahal" <?= $sort === 'termahal' ? 'selected' : '' ?>>Harga Termahal</option>
        </select>
      </div>
    </div>

    <?php if ($q !== '' || $commodity !== '' || $sort !== 'terbaru'): ?>
      <a href="<?= base_url('buyer/katalog') ?>" class="btn btn-outline-secondary btn-sm">Reset Filter</a>
    <?php endif; ?>
  </div>
</form>

<?php if (empty($listings)): ?>
  <div class="card border shadow-sm">
    <div class="card-body text-center py-5 text-secondary">
      <i class="bi bi-search fs-1 d-block mb-2 opacity-50"></i>
      <p class="mb-0">Belum ada hasil panen yang sesuai dengan pencarian Anda.</p>
    </div>
  </div>
<?php else: ?>
  <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-xl-4 g-3">
    <?php foreach ($listings as $item): ?>
      <?php
        $img = trim((string) ($item['image_path'] ?? ''));
        $imgUrl = $img !== '' ? (str_starts_with($img, 'http') ? $img : base_url($img)) : '';
      ?>
      <div class="col">
        <a href="<?= base_url('buyer/katalog/' . $item['id']) ?>" class="card h-100 border shadow-sm text-decoration-none text-body overflow-hidden">
          <div class="position-relative bg-light" style="height: 180px;">
            <?php if ($imgUrl !== ''): ?>
              <img src="<?= esc($imgUrl) ?>" alt="<?= esc($item['title']) ?>" class="w-100 h-100 object-fit-cover" loading="lazy">
            <?php else: ?>
              <div class="w-100 h-100 d-flex align-items-center justify-content-center bg-success-subtle text-success fw-bold fs-2">
                <?= esc(mb_strtoupper(mb_substr($item['commodity'] ?? 'P', 0, 2))) ?>
              </div>
            <?php endif; ?>
            <span class="badge text-bg-primary position-absolute top-0 start-0 m-2"><?= esc($item['commodity']) ?></span>
          </div>

          <div class="card-body d-flex flex-column">
            <h3 class="h6 fw-bold text-dark mb-1 text-truncate"><?= esc($item['title']) ?></h3>
            <div class="small text-secondary mb-1">
              <i class="bi bi-person me-1"></i><?= esc($item['seller_name']) ?>
            </div>
            <?php if (! empty($item['location'])): ?>
              <div class="text-secondary mb-2" style="font-size: 0.75rem;">
                <i class="bi bi-geo-alt me-1"></i><?= esc($item['location']) ?>
              </div>
            <?php endif; ?>

            <div class="mt-auto pt-2 border-top">
              <div class="fs-5 fw-bold text-primary">
                Rp <?= number_format((float) $item['price_per_unit'], 0, ',', '.') ?>
                <span class="small fw-normal text-secondary">/ <?= esc($item['unit']) ?></span>
              </div>
              <div class="d-flex justify-content-between text-secondary mt-1" style="font-size: 0.75rem;">
                <span>Stok: <strong><?= number_format((float) $item['quantity_available'], 2, ',', '.') ?> <?= esc($item['unit']) ?></strong></span>
                <span>Min: <?= number_format((float) $item['min_order'], 2, ',', '.') ?></span>
              </div>
            </div>
          </div>
        </a>
      </div>
    <?php endforeach; ?>
  </div>

  <?php if (isset($pager)): ?>
    <div class="mt-4 d-flex justify-content-center">
      <?= $pager->links('katalog') ?>
    </div>
  <?php endif; ?>
<?php endif; ?>
<?= $this->endSection() ?>
