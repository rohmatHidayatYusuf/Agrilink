<?php
/**
 * ProductDetail Component (2-column Shopee-style product detail view)
 *
 * Props:
 * - array  $estimates Optional user estimates for allocation dropdown
 * - string $q         Current search keyword
 * - string $category  Current active category
 */
$estimates = $estimates ?? [];
?>
<section class="sp-detail-view" id="saprotanDetailView" hidden aria-live="polite">
  <div class="sp-container">
    <!-- Breadcrumb & Back -->
    <div class="sp-detail-topbar">
      <button type="button" class="sp-back-btn" id="detailBackBtn">
        <svg viewBox="0 0 24 24" class="sp-icon-sm" aria-hidden="true">
          <polyline points="15 18 9 12 15 6"></polyline>
        </svg>
        <span>Kembali ke Daftar Produk</span>
      </button>
      <nav class="sp-breadcrumb" aria-label="Breadcrumb">
        <a href="<?= base_url('petani/saprotan') ?>" id="detailBreadcrumbHome">Marketplace Saprotan</a>
        <span class="sp-bc-sep">&rsaquo;</span>
        <span id="detailBreadcrumbCategory">-</span>
        <span class="sp-bc-sep">&rsaquo;</span>
        <span class="sp-bc-current" id="detailBreadcrumbName">-</span>
      </nav>
    </div>

    <!-- Main 2-column Shopee Detail Card -->
    <div class="sp-detail-card">
      <!-- Left Column: Gallery + Share -->
      <div class="sp-detail-gallery">
        <div class="sp-detail-main-media" id="detailMainMedia">
          <img src="" alt="" id="detailMainImg" class="sp-product-img" style="display:none;">
          <div id="detailMainPlaceholder" class="sp-product-placeholder sp-detail-placeholder">
            <svg viewBox="0 0 24 24" class="sp-placeholder-svg" id="detailPlaceholderSvg" aria-hidden="true"></svg>
            <span class="sp-placeholder-label" id="detailPlaceholderLabel">Benih</span>
          </div>
          <span class="sp-badge-category sp-detail-cat-badge" id="detailCategoryBadge">Benih</span>
        </div>

        <div class="sp-thumb-strip" id="detailThumbStrip" role="tablist" aria-label="Galeri gambar produk">
          <!-- Thumbnails populated dynamically by saprotan-marketplace.js -->
        </div>

        <div class="sp-share-row">
          <span class="sp-share-label">Bagikan:</span>
          <button type="button" class="sp-share-btn" id="detailShareBtn">
            <svg viewBox="0 0 24 24" class="sp-icon-sm" aria-hidden="true">
              <circle cx="18" cy="5" r="3"></circle>
              <circle cx="6" cy="12" r="3"></circle>
              <circle cx="18" cy="19" r="3"></circle>
              <line x1="8.59" y1="13.51" x2="15.42" y2="17.49"></line>
              <line x1="15.41" y1="6.51" x2="8.59" y2="10.49"></line>
            </svg>
            <span>Salin Tautan</span>
          </button>
        </div>
      </div>

      <!-- Right Column: Info, Price Block, Allocation/Address/Qty Form, Action Buttons -->
      <div class="sp-detail-info">
        <div class="sp-detail-badges">
          <span class="sp-verified-pill">
            <svg viewBox="0 0 24 24" class="sp-verified-icon" aria-hidden="true">
              <polyline points="20 6 9 17 4 12"></polyline>
            </svg>
            Supplier Terverifikasi
          </span>
          <span class="sp-cat-pill" id="detailCatPill">Benih</span>
        </div>

        <h1 class="sp-detail-title" id="detailProductName">Nama Produk</h1>

        <div class="sp-detail-stats">
          <span class="sp-stat-item">
            <strong id="detailStatusLabel">Aktif</strong> &bull; Produk Resmi
          </span>
          <span class="sp-stat-divider">|</span>
          <span class="sp-stat-item">
            Stok Tersedia: <strong id="detailStatStock">0</strong>
          </span>
          <span class="sp-stat-divider">|</span>
          <span class="sp-stat-item">
            Satuan: <strong id="detailStatUnit">kg</strong>
          </span>
        </div>

        <!-- Price Block -->
        <div class="sp-price-block">
          <div class="sp-price-main">
            <span class="sp-detail-price" id="detailPrice">Rp0</span>
            <span class="sp-detail-unit" id="detailUnit">/ kg</span>
          </div>
          <div class="sp-price-subnote">Harga langsung dari supplier terverifikasi</div>
        </div>

        <!-- Order Form (preserves exact endpoint & field names) -->
        <form action="<?= base_url('petani/saprotan/order') ?>" method="post" id="detailOrderForm" class="sp-detail-form">
          <?= csrf_field() ?>
          <input type="hidden" name="product_id" id="detailProductId" value="">

          <div class="sp-spec-row">
            <div class="sp-spec-label">Supplier</div>
            <div class="sp-spec-value">
              <strong id="detailSupplierName">-</strong>
              <span class="sp-shipping-note">Pengiriman langsung dari gudang supplier</span>
            </div>
          </div>

          <div class="sp-spec-row">
            <label for="detailEstimateId" class="sp-spec-label">Alokasi Lahan</label>
            <div class="sp-spec-value">
              <select name="estimate_id" id="detailEstimateId" class="sp-input">
                <option value="">-- Alokasi Lahan / Estimasi (Opsional) --</option>
                <?php foreach ($estimates as $est): ?>
                  <option value="<?= esc($est['id']) ?>">
                    <?= esc($est['farm_name']) ?> — <?= esc($est['commodity']) ?>
                  </option>
                <?php endforeach; ?>
              </select>
              <span class="sp-field-hint">Hubungkan pembelian ini ke estimasi modal lahan Anda (opsional).</span>
            </div>
          </div>

          <div class="sp-spec-row">
            <label for="detailShippingAddress" class="sp-spec-label">Alamat Pengiriman</label>
            <div class="sp-spec-value">
              <textarea
                name="shipping_address"
                id="detailShippingAddress"
                class="sp-textarea"
                rows="2"
                placeholder="Masukkan alamat lengkap pengiriman (jalan/dusun, desa, kecamatan)..."
                required
              ></textarea>
            </div>
          </div>

          <div class="sp-spec-row">
            <label for="detailQuantityInput" class="sp-spec-label">Kuantitas</label>
            <div class="sp-spec-value">
              <div class="sp-qty-wrap">
                <div class="sp-stepper" role="group" aria-label="Pengatur jumlah">
                  <button type="button" class="sp-step-btn" id="qtyDecreaseBtn" aria-label="Kurangi jumlah">&minus;</button>
                  <input
                    type="number"
                    name="quantity"
                    id="detailQuantityInput"
                    class="sp-step-input"
                    value="1"
                    min="0.01"
                    step="0.01"
                    required
                  >
                  <button type="button" class="sp-step-btn" id="qtyIncreaseBtn" aria-label="Tambah jumlah">+</button>
                </div>
                <span class="sp-qty-avail" id="detailQtyAvail">Tersedia 0 kg</span>
              </div>
              <div class="sp-qty-error" id="detailQtyError" hidden></div>
            </div>
          </div>

          <div class="sp-subtotal-bar">
            <span>Estimasi Subtotal</span>
            <strong id="detailSubtotal">Rp0</strong>
          </div>

          <div class="sp-detail-actions">
            <button type="button" class="sp-btn sp-btn-outline-green" id="addToCartBtn">
              <svg viewBox="0 0 24 24" class="sp-icon" aria-hidden="true">
                <circle cx="9" cy="21" r="1"></circle>
                <circle cx="20" cy="21" r="1"></circle>
                <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
              </svg>
              <span>Masukkan Keranjang</span>
            </button>

            <button type="submit" class="sp-btn sp-btn-solid-green" id="orderNowBtn">
              <span>Pesan Sekarang</span>
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- Product Description & Specification Card -->
    <div class="sp-detail-desc-card">
      <div class="sp-desc-section-title">Spesifikasi &amp; Deskripsi Produk</div>
      <div class="sp-desc-grid">
        <div class="sp-desc-row">
          <span class="sp-desc-key">Kategori</span>
          <span class="sp-desc-val" id="detailSpecCategory">-</span>
        </div>
        <div class="sp-desc-row">
          <span class="sp-desc-key">Supplier</span>
          <span class="sp-desc-val" id="detailSpecSupplier">-</span>
        </div>
        <div class="sp-desc-row">
          <span class="sp-desc-key">Satuan</span>
          <span class="sp-desc-val" id="detailSpecUnit">-</span>
        </div>
        <div class="sp-desc-row">
          <span class="sp-desc-key">Stok</span>
          <span class="sp-desc-val" id="detailSpecStock">-</span>
        </div>
      </div>
      <div class="sp-desc-body" id="detailDescription">Tidak ada deskripsi tambahan.</div>
    </div>
  </div>
</section>
