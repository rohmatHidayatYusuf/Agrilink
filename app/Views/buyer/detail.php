<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
$img    = trim((string) ($item['image_path'] ?? ''));
$imgUrl = $img !== '' ? (str_starts_with($img, 'http') ? $img : base_url($img)) : '';
$avail  = (float) ($item['quantity_available'] ?? 0);
$canBuy = ($item['status'] === 'active' && $avail > 0);
?>
<div class="mx-auto" style="max-width: 980px;">
  <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <a href="<?= base_url('buyer/katalog') ?>" class="btn btn-outline-secondary btn-sm">
      <i class="bi bi-arrow-left me-1"></i> Kembali ke Katalog
    </a>
    <a href="<?= base_url('buyer/keranjang') ?>" class="btn btn-primary btn-sm">
      <i class="bi bi-cart3 me-1"></i> Keranjang (<?= (int) ($cartCount ?? 0) ?>)
    </a>
  </div>

  <div class="card border shadow-sm mb-4">
    <div class="card-body p-4">
      <div class="row g-4 align-items-start">
        <div class="col-md-5">
          <?php if ($imgUrl !== ''): ?>
            <img src="<?= esc($imgUrl) ?>" alt="<?= esc($item['title']) ?>" class="img-fluid rounded-3 border w-100 object-fit-cover" style="max-height: 360px;">
          <?php else: ?>
            <div class="w-100 rounded-3 border bg-success-subtle text-success d-flex align-items-center justify-content-center fw-bold" style="height: 300px; font-size: 3rem;">
              <?= esc(mb_strtoupper(mb_substr($item['commodity'] ?? 'P', 0, 2))) ?>
            </div>
          <?php endif; ?>
        </div>

        <div class="col-md-7">
          <span class="badge text-bg-success mb-2"><?= esc($item['commodity']) ?></span>
          <h2 class="h4 fw-bold text-dark mb-2"><?= esc($item['title']) ?></h2>
          <div class="small text-secondary mb-3">
            Petani Penjual: <strong class="text-dark"><?= esc($item['seller_name']) ?></strong>
            <?php if (! empty($item['location']) || ! empty($item['storage_location'])): ?>
              &bull; Lokasi: <strong class="text-dark"><?= esc($item['location'] ?: $item['storage_location']) ?></strong>
            <?php endif; ?>
          </div>

          <div class="p-3 rounded-3 bg-success-subtle border border-success-subtle mb-3">
            <div class="fs-3 fw-bold text-primary">
              Rp <?= number_format((float) $item['price_per_unit'], 0, ',', '.') ?>
              <span class="fs-6 fw-normal text-success-emphasis">/ <?= esc($item['unit']) ?></span>
            </div>
            <div class="small text-success-emphasis mt-1">
              Stok Tersedia: <strong><?= number_format($avail, 2, ',', '.') ?> <?= esc($item['unit']) ?></strong>
              &bull; Minimal Pembelian: <strong><?= number_format((float) $item['min_order'], 2, ',', '.') ?> <?= esc($item['unit']) ?></strong>
            </div>
          </div>

          <div class="small text-body mb-3">
            <strong>Deskripsi &amp; Kualitas Hasil Panen:</strong>
            <p class="mt-1 mb-1"><?= nl2br(esc($item['description'] ?: 'Hasil panen segar langsung dari petani.')) ?></p>
            <?php if (! empty($item['quality_notes'])): ?>
              <div class="text-secondary">Catatan Kualitas: <?= esc($item['quality_notes']) ?></div>
            <?php endif; ?>
            <?php if (! empty($item['harvest_date'])): ?>
              <div class="text-secondary">Tanggal Panen: <?= esc(date('d M Y', strtotime($item['harvest_date']))) ?></div>
            <?php endif; ?>
          </div>

          <?php if ($canBuy): ?>
            <form action="<?= base_url('buyer/keranjang/add') ?>" method="post">
              <?= csrf_field() ?>
              <input type="hidden" name="harvest_listing_id" value="<?= (int) $item['id'] ?>">

              <div class="mb-3">
                <label class="form-label small fw-semibold">Jumlah Pembelian (<?= esc($item['unit']) ?>) *</label>
                <input type="number" step="0.01" min="<?= (float) $item['min_order'] ?>" max="<?= $avail ?>" name="quantity" class="form-control" value="<?= (float) $item['min_order'] ?>" required>
              </div>

              <div class="d-flex gap-2 flex-wrap">
                <button type="submit" class="btn btn-outline-primary flex-grow-1">
                  <i class="bi bi-cart-plus me-1"></i> Tambah ke Keranjang
                </button>
                <button type="submit" name="buy_now" value="1" class="btn btn-primary flex-grow-1">
                  Beli Langsung
                </button>
              </div>
            </form>
          <?php else: ?>
            <div class="alert alert-danger mb-0">Produk saat ini tidak tersedia atau stok sudah habis.</div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>

  <div class="card border shadow-sm">
    <div class="card-header bg-white py-3">
      <h3 class="h6 fw-bold mb-0">Spesifikasi &amp; Deskripsi Produk</h3>
    </div>
    <div class="card-body">
      <div class="row g-3 pb-3 mb-3 border-bottom">
        <div class="col-sm-4">
          <div class="small text-secondary">Komoditas</div>
          <div class="fw-semibold text-dark"><?= esc($item['commodity'] ?? '-') ?></div>
        </div>
        <div class="col-sm-4">
          <div class="small text-secondary">Petani Penjual</div>
          <div class="fw-semibold text-dark"><?= esc($item['seller_name'] ?? '-') ?></div>
        </div>
        <?php if (! empty($item['location'])): ?>
          <div class="col-sm-4">
            <div class="small text-secondary">Lokasi</div>
            <div class="fw-semibold text-dark"><?= esc($item['location']) ?></div>
          </div>
        <?php endif; ?>
        <?php if (! empty($item['harvest_date'])): ?>
          <div class="col-sm-4">
            <div class="small text-secondary">Tanggal Panen</div>
            <div class="fw-semibold text-dark"><?= esc($item['harvest_date']) ?></div>
          </div>
        <?php endif; ?>
        <?php if (! empty($item['quality_notes'])): ?>
          <div class="col-sm-4">
            <div class="small text-secondary">Kualitas / Grade</div>
            <div class="fw-semibold text-dark"><?= esc($item['quality_notes']) ?></div>
          </div>
        <?php endif; ?>
        <div class="col-sm-4">
          <div class="small text-secondary">Satuan &amp; Minimal Order</div>
          <div class="fw-semibold text-dark"><?= number_format((float) ($item['min_order'] ?? 1), 2, ',', '.') ?> <?= esc($item['unit'] ?? 'kg') ?></div>
        </div>
      </div>

      <h4 class="h6 fw-bold mb-2">Deskripsi Produk</h4>
      <p class="small text-secondary mb-0">
        <?= ! empty($item['description']) ? nl2br(esc($item['description'])) : 'Tidak ada deskripsi tambahan dari petani.' ?>
      </p>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
