<?= $this->extend('layouts/main') ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="<?= base_url('assets/css/saprotan-marketplace.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$q = $q ?? '';
$category = $category ?? '';
$products = $products ?? [];
$estimates = $estimates ?? [];

$serializedProducts = array_map(static function (array $prod): array {
    $img = trim((string) ($prod['image'] ?? ''));
    return [
        'id'            => (int) $prod['id'],
        'supplier_id'   => (int) $prod['supplier_id'],
        'supplier_name' => (string) ($prod['supplier_name'] ?? ''),
        'name'          => (string) ($prod['name'] ?? ''),
        'category'      => (string) ($prod['category'] ?? ''),
        'description'   => (string) ($prod['description'] ?? ''),
        'price'         => (float) ($prod['price'] ?? 0),
        'unit'          => (string) ($prod['unit'] ?? ''),
        'stock'         => (float) ($prod['stock'] ?? 0),
        'image'         => $img,
        'image_url'     => $img !== '' ? (str_starts_with($img, 'http') ? $img : base_url($img)) : '',
        'status'        => (string) ($prod['status'] ?? 'active'),
    ];
}, $products);

$payloadJson = json_encode([
    'products' => $serializedProducts,
    'orderUrl' => base_url('petani/saprotan/order'),
    'baseUrl'  => base_url('petani/saprotan'),
    'csrf'     => [
        'name' => csrf_token(),
        'hash' => csrf_hash(),
    ],
], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
?>

<div class="sp-shell">
  <!-- Sticky Green Shopee-style Header -->
  <header class="sp-header">
    <div class="sp-header-utility">
      <div class="sp-container sp-utility-inner">
        <span>Sarana Produksi Pertanian dari Supplier Terverifikasi</span>
        <div class="sp-utility-links">
          <a href="<?= base_url('petani/pesanan') ?>">Pesanan Saya</a>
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

        <a href="<?= base_url('petani/saprotan') ?>" class="sp-brand">
          <div class="sp-brand-logo" aria-hidden="true">
            <svg viewBox="0 0 24 24" class="sp-icon">
              <path d="M12 22V9"></path>
              <path d="M12 10c0-5 4-7 8-7 0 4-2 8-8 7z"></path>
              <path d="M12 14c0-5-4-7-8-7 0 4 2 8 8 7z"></path>
            </svg>
          </div>
          <div class="sp-brand-text">
            <span class="sp-brand-name">Saprotan Marketplace</span>
            <span class="sp-brand-sub">AgriLink Terverifikasi</span>
          </div>
        </a>
      </div>

      <?= view('petani/components/search_bar', [
          'q'        => $q,
          'category' => $category,
      ]) ?>

      <div class="sp-header-right">
        <button type="button" class="sp-cart-trigger" id="saprotanCartBtn" aria-label="Buka Keranjang Belanja">
          <svg viewBox="0 0 24 24" class="sp-icon" aria-hidden="true">
            <circle cx="9" cy="21" r="1"></circle>
            <circle cx="20" cy="21" r="1"></circle>
            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
          </svg>
          <span class="sp-cart-badge" id="cartBadgeCount">0</span>
        </button>
      </div>
    </div>
  </header>

  <!-- Horizontal Category Chips -->
  <?= view('petani/components/category_chips', [
      'q'        => $q,
      'category' => $category,
  ]) ?>

  <!-- Product Listing Grid Section -->
  <section class="sp-grid-section" id="saprotanGridSection">
    <div class="sp-container">
      <div class="sp-result-bar">
        <div>
          Menampilkan <strong><?= count($products) ?></strong> produk
          <?php if ($category !== ''): ?>
            dalam kategori <strong><?= esc($category) ?></strong>
          <?php endif; ?>
          <?php if ($q !== ''): ?>
            untuk kata kunci "<strong><?= esc($q) ?></strong>"
          <?php endif; ?>
        </div>
        <?php if ($q !== '' || $category !== ''): ?>
          <a href="<?= base_url('petani/saprotan') ?>" class="sp-result-reset">Reset Filter</a>
        <?php endif; ?>
      </div>

      <!-- Loading Skeleton (shown during filter/search transitions) -->
      <div class="sp-skeleton-grid" id="saprotanSkeleton" hidden aria-hidden="true">
        <?php for ($i = 0; $i < 10; $i++): ?>
          <div class="sp-skeleton-card">
            <div class="sp-skeleton-img"></div>
            <div class="sp-skeleton-body">
              <div class="sp-skeleton-line"></div>
              <div class="sp-skeleton-line short"></div>
              <div class="sp-skeleton-line price"></div>
            </div>
          </div>
        <?php endfor; ?>
      </div>

      <?php if (empty($products)): ?>
        <div class="sp-empty-state" id="saprotanProductGrid">
          <svg viewBox="0 0 24 24" class="sp-empty-icon sp-icon" aria-hidden="true">
            <circle cx="11" cy="11" r="8"></circle>
            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
            <line x1="8" y1="11" x2="14" y2="11"></line>
          </svg>
          <div class="sp-empty-title">Produk tidak ditemukan</div>
          <p class="sp-empty-desc">
            Maaf, tidak ada produk saprotan yang sesuai dengan pencarian atau kategori yang dipilih.
          </p>
          <a href="<?= base_url('petani/saprotan') ?>" class="sp-btn sp-btn-solid-green">Lihat Semua Produk</a>
        </div>
      <?php else: ?>
        <div class="sp-product-grid" id="saprotanProductGrid">
          <?php foreach ($products as $prod): ?>
            <?= view('petani/components/product_card', ['prod' => $prod]) ?>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </section>

  <!-- Product Detail View (2-column Shopee Layout) -->
  <?= view('petani/components/product_detail', [
      'estimates' => $estimates,
      'q'         => $q,
      'category'  => $category,
  ]) ?>
</div>

<!-- Cart Modal -->
<div class="modal-overlay" id="modalKeranjangSaprotan">
  <div class="modal-content sp-cart-modal-content">
    <div class="modal-header">
      <h3 class="modal-title">Keranjang Saprotan</h3>
      <button type="button" class="modal-close" data-modal-close aria-label="Tutup Keranjang">&times;</button>
    </div>
    <div class="modal-body">
      <div class="sp-cart-list" id="cartItemsContainer"></div>
    </div>
    <div class="modal-footer" style="display:flex;justify-content:space-between;align-items:center;gap:12px;">
      <button type="button" class="btn btn-secondary" data-modal-close>Tutup</button>
      <button type="button" class="btn btn-primary" id="cartCheckoutBtn" style="background:#15803d;border-color:#15803d;">Checkout Sekarang</button>
    </div>
  </div>
</div>

<!-- Toast Feedback -->
<div class="sp-toast" id="saprotanToast" role="status" aria-live="polite"></div>

<!-- Product Dataset for Detail & Cart Interaction -->
<script type="application/json" id="saprotanProductsData"><?= $payloadJson ?></script>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url('assets/js/saprotan-marketplace.js') ?>"></script>
<?= $this->endSection() ?>
