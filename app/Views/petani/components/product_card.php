<?php
/**
 * ProductCard Component (compact Shopee-style card, clickable to detail view)
 *
 * Props:
 * - array $prod Product record with supplier_name
 */
$stockVal = (float) ($prod['stock'] ?? 0);
$formattedStock = fmod($stockVal, 1.0) === 0.0
    ? number_format($stockVal, 0, ',', '.')
    : rtrim(rtrim(number_format($stockVal, 2, ',', '.'), '0'), ',');
$formattedPrice = number_format((float) ($prod['price'] ?? 0), 0, ',', '.');
?>
<article
  class="sp-product-card"
  role="button"
  tabindex="0"
  data-product-trigger="<?= esc($prod['id']) ?>"
  aria-label="Lihat detail <?= esc($prod['name']) ?>"
>
  <div class="sp-card-media">
    <?= view('petani/components/product_image', [
        'image'    => $prod['image'] ?? '',
        'name'     => $prod['name'] ?? '',
        'category' => $prod['category'] ?? 'Benih',
    ]) ?>
    <span class="sp-badge-category"><?= esc($prod['category']) ?></span>
    <span class="sp-badge-verified" title="Supplier Terverifikasi">
      <svg viewBox="0 0 24 24" class="sp-verified-icon" aria-hidden="true">
        <polyline points="20 6 9 17 4 12"></polyline>
      </svg>
      Terverifikasi
    </span>
    <?php if ($stockVal > 0 && $stockVal <= 10): ?>
      <span class="sp-badge-lowstock">Stok Terbatas</span>
    <?php endif; ?>
  </div>

  <div class="sp-card-body">
    <h3 class="sp-card-title"><?= esc($prod['name']) ?></h3>

    <div class="sp-card-price-row">
      <span class="sp-card-price">Rp<?= $formattedPrice ?></span>
      <span class="sp-card-unit">/<?= esc($prod['unit']) ?></span>
    </div>

    <div class="sp-card-footer">
      <span class="sp-card-supplier" title="<?= esc($prod['supplier_name']) ?>">
        <?= esc($prod['supplier_name']) ?>
      </span>
      <span class="sp-card-stock">Stok <?= $formattedStock ?> <?= esc($prod['unit']) ?></span>
    </div>
  </div>
</article>
