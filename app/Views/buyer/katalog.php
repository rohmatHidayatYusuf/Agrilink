<?= $this->extend('layouts/main') ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="<?= base_url('assets/css/saprotan-marketplace.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$q           = $q ?? '';
$commodity   = $commodity ?? '';
$sort        = $sort ?? 'terbaru';
$listings    = $listings ?? [];
$commodities = $commodities ?? [];
$cartCount   = (int) ($cartCount ?? 0);
?>

<div class="sp-shell">
  <header class="sp-header">
    <div class="sp-header-utility">
      <div class="sp-container sp-utility-inner">
        <span>Hasil Panen Segar Langsung dari Petani Terverifikasi</span>
        <div class="sp-utility-links">
          <a href="<?= base_url('buyer/pesanan') ?>">Pesanan Saya</a>
          <a href="<?= base_url('profile') ?>">Profil</a>
          <a href="<?= base_url('logout') ?>">Keluar</a>
        </div>
      </div>
    </div>

    <div class="sp-container sp-header-main">
      <div class="sp-brand-wrap">
        <button type="button" id="sidebarToggleBtn" class="sp-mobile-menu-btn" aria-label="Buka Menu Navigasi">
          <svg viewBox="0 0 24 24" class="sp-icon" aria-hidden="true">
            <line x1="3" y1="6" x2="21" y2="6"></line>
            <line x1="3" y1="12" x2="21" y2="12"></line>
            <line x1="3" y1="18" x2="21" y2="18"></line>
          </svg>
        </button>

        <a href="<?= base_url('buyer/katalog') ?>" class="sp-brand">
          <div class="sp-brand-logo" aria-hidden="true">
            <svg viewBox="0 0 24 24" class="sp-icon">
              <path d="M12 22V9"></path>
              <path d="M12 10c0-5 4-7 8-7 0 4-2 8-8 7z"></path>
              <path d="M12 14c0-5-4-7-8-7 0 4 2 8 8 7z"></path>
            </svg>
          </div>
          <div class="sp-brand-text">
            <strong>Katalog Hasil Tani</strong>
            <span>AgriLink Marketplace</span>
          </div>
        </a>
      </div>

      <form action="<?= base_url('buyer/katalog') ?>" method="get" class="sp-search-form" style="flex:1;max-width:560px;">
        <input type="hidden" name="commodity" value="<?= esc($commodity) ?>">
        <input type="hidden" name="sort" value="<?= esc($sort) ?>">
        <div class="sp-search-wrap" style="background:#fff;display:flex;align-items:center;padding:3px;border-radius:8px;width:100%;">
          <input
            type="text"
            name="q"
            class="sp-search-input"
            style="background:#fff;color:#111827;flex:1;min-width:0;border:none;outline:none;padding:8px 12px;"
            placeholder="Cari komoditas, judul penawaran, atau petani..."
            value="<?= esc($q) ?>"
          >
          <button type="submit" class="sp-search-btn" aria-label="Cari" style="flex-shrink:0;">Cari</button>
        </div>
      </form>

      <a href="<?= base_url('buyer/keranjang') ?>" class="sp-cart-btn" style="text-decoration:none;display:inline-flex;align-items:center;gap:8px;color:#fff;font-weight:600;padding:8px 14px;border-radius:8px;background:rgba(255,255,255,0.16);position:static;">
        <span>Keranjang</span>
        <span class="sp-cart-badge" style="position:static;background:#fff;color:#15803d;border-radius:999px;padding:2px 8px;font-size:12px;font-weight:700;"><?= $cartCount ?></span>
      </a>
    </div>
  </header>

  <main class="sp-main">
    <?php if (session()->getFlashdata('success')): ?>
      <div class="alert alert-success mb-3"><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
      <div class="alert alert-danger mb-3"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <!-- Filter & Sort Bar -->
    <form action="<?= base_url('buyer/katalog') ?>" method="get" style="display:flex;flex-wrap:wrap;gap:10px;align-items:center;justify-content:space-between;background:#fff;border:1px solid #e5e7eb;border-radius:10px;padding:12px 16px;margin-bottom:16px;">
      <input type="hidden" name="q" value="<?= esc($q) ?>">
      <div style="display:flex;flex-wrap:wrap;gap:10px;align-items:center;">
        <label style="font-size:13px;font-weight:600;color:#374151;">Komoditas:</label>
        <select name="commodity" class="form-control" style="width:auto;min-width:160px;" onchange="this.form.submit()">
          <option value="">Semua Komoditas</option>
          <?php foreach ($commodities as $c): ?>
            <option value="<?= esc($c) ?>" <?= $commodity === $c ? 'selected' : '' ?>><?= esc($c) ?></option>
          <?php endforeach; ?>
        </select>

        <label style="font-size:13px;font-weight:600;color:#374151;margin-left:8px;">Urutkan:</label>
        <select name="sort" class="form-control" style="width:auto;min-width:160px;" onchange="this.form.submit()">
          <option value="terbaru" <?= $sort === 'terbaru' ? 'selected' : '' ?>>Produk Terbaru</option>
          <option value="termurah" <?= $sort === 'termurah' ? 'selected' : '' ?>>Harga Termurah</option>
          <option value="termahal" <?= $sort === 'termahal' ? 'selected' : '' ?>>Harga Termahal</option>
        </select>
      </div>

      <?php if ($q !== '' || $commodity !== '' || $sort !== 'terbaru'): ?>
        <a href="<?= base_url('buyer/katalog') ?>" class="btn btn-secondary btn-sm">Reset Filter</a>
      <?php endif; ?>
    </form>

    <?php if (empty($listings)): ?>
      <div class="sp-empty">
        <p>Belum ada hasil panen yang sesuai dengan pencarian Anda.</p>
      </div>
    <?php else: ?>
      <div class="sp-grid" style="display:grid;grid-template-columns:repeat(auto-fill, minmax(240px, 1fr));gap:16px;">
        <?php foreach ($listings as $item): ?>
          <?php
            $img = trim((string) ($item['image_path'] ?? ''));
            $imgUrl = $img !== '' ? (str_starts_with($img, 'http') ? $img : base_url($img)) : '';
          ?>
          <article class="sp-card">
            <a href="<?= base_url('buyer/katalog/' . $item['id']) ?>" class="sp-card-media" style="display:block;text-decoration:none;">
              <?php if ($imgUrl !== ''): ?>
                <img src="<?= esc($imgUrl) ?>" alt="<?= esc($item['title']) ?>" loading="lazy">
              <?php else: ?>
                <div class="sp-card-placeholder">
                  <span><?= esc(mb_strtoupper(mb_substr($item['commodity'] ?? 'P', 0, 2))) ?></span>
                </div>
              <?php endif; ?>
              <span class="sp-cat-badge"><?= esc($item['commodity']) ?></span>
            </a>

            <div class="sp-card-body">
              <h3 class="sp-card-title">
                <a href="<?= base_url('buyer/katalog/' . $item['id']) ?>" style="color:inherit;text-decoration:none;">
                  <?= esc($item['title']) ?>
                </a>
              </h3>
              <div class="sp-card-supplier">Petani: <?= esc($item['seller_name']) ?></div>
              <?php if (! empty($item['location'])): ?>
                <div class="sp-card-supplier" style="font-size:11px;">Lokasi: <?= esc($item['location']) ?></div>
              <?php endif; ?>

              <div class="sp-card-price">
                Rp <?= number_format((float) $item['price_per_unit'], 0, ',', '.') ?>
                <span class="sp-card-unit">/ <?= esc($item['unit']) ?></span>
              </div>

              <div class="sp-card-meta">
                <span>Stok: <strong><?= number_format((float) $item['quantity_available'], 2, ',', '.') ?> <?= esc($item['unit']) ?></strong></span>
                <span>Min: <?= number_format((float) $item['min_order'], 2, ',', '.') ?></span>
              </div>

              <div class="sp-card-actions" style="margin-top:auto;padding-top:10px;display:flex;gap:8px;">
                <a href="<?= base_url('buyer/katalog/' . $item['id']) ?>" class="sp-btn sp-btn-outline-green" style="flex:1;text-align:center;text-decoration:none;display:inline-flex;align-items:center;justify-content:center;">
                  Detail
                </a>
                <form action="<?= base_url('buyer/keranjang/add') ?>" method="post" style="flex:1;margin:0;">
                  <?= csrf_field() ?>
                  <input type="hidden" name="harvest_listing_id" value="<?= (int) $item['id'] ?>">
                  <input type="hidden" name="quantity" value="<?= (float) $item['min_order'] ?>">
                  <button type="submit" class="sp-btn sp-btn-solid-green" style="width:100%;">
                    + Keranjang
                  </button>
                </form>
              </div>
            </div>
          </article>
        <?php endforeach; ?>
      </div>

      <?php if (isset($pager)): ?>
        <div style="margin-top:20px;display:flex;justify-content:center;">
          <?= $pager->links('katalog') ?>
        </div>
      <?php endif; ?>
    <?php endif; ?>
  </main>
</div>
<?= $this->endSection() ?>
