<?php
/**
 * ProductImage Helper Component
 * Renders product image or clean category placeholder SVG.
 *
 * Props:
 * - string $image
 * - string $name
 * - string $category
 */
$image = trim((string) ($image ?? ''));
$name = (string) ($name ?? 'Produk Saprotan');
$category = (string) ($category ?? 'Benih');

$placeholderMap = [
    'Benih' => [
        'bg'     => '#f0fdf4',
        'stroke' => '#15803d',
        'svg'    => '<path d="M12 22V9"/><path d="M12 10c0-5 4-7 8-7 0 4-2 8-8 7z"/><path d="M12 14c0-5-4-7-8-7 0 4 2 8 8 7z"/>',
    ],
    'Pupuk' => [
        'bg'     => '#ecfdf5',
        'stroke' => '#16a34a',
        'svg'    => '<path d="M6 7h12l1.2 13H4.8L6 7z"/><path d="M9 7V5a3 3 0 0 1 6 0v2"/><path d="M9 13h6"/><path d="M12 10v6"/>',
    ],
    'Pestisida' => [
        'bg'     => '#f0f9ff',
        'stroke' => '#0284c7',
        'svg'    => '<path d="M10 2v4"/><path d="M8 6h8v3l2 3v8a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2v-8l2-3V6z"/><path d="M14 4h4"/>',
    ],
    'Alat' => [
        'bg'     => '#fffbeb',
        'stroke' => '#d97706',
        'svg'    => '<path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/>',
    ],
];

$theme = $placeholderMap[$category] ?? $placeholderMap['Benih'];
?>
<?php if ($image !== ''): ?>
  <img
    src="<?= esc(str_starts_with($image, 'http') ? $image : base_url($image)) ?>"
    alt="<?= esc($name) ?>"
    class="sp-product-img"
    loading="lazy"
    onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
  >
  <div class="sp-product-placeholder" style="display:none; background: <?= $theme['bg'] ?>; color: <?= $theme['stroke'] ?>;">
    <svg viewBox="0 0 24 24" class="sp-placeholder-svg" aria-hidden="true"><?= $theme['svg'] ?></svg>
    <span class="sp-placeholder-label"><?= esc($category) ?></span>
  </div>
<?php else: ?>
  <div class="sp-product-placeholder" style="background: <?= $theme['bg'] ?>; color: <?= $theme['stroke'] ?>;">
    <svg viewBox="0 0 24 24" class="sp-placeholder-svg" aria-hidden="true"><?= $theme['svg'] ?></svg>
    <span class="sp-placeholder-label"><?= esc($category) ?></span>
  </div>
<?php endif; ?>
