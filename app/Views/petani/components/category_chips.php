<?php
/**
 * CategoryChips Component
 *
 * Props:
 * - string $q        Current search keyword
 * - string $category Current active category
 */
$q = $q ?? '';
$category = $category ?? '';

$categories = [
    [
        'value' => '',
        'label' => 'Semua',
        'icon'  => '<rect x="3" y="3" width="7" height="7" rx="1"></rect><rect x="14" y="3" width="7" height="7" rx="1"></rect><rect x="3" y="14" width="7" height="7" rx="1"></rect><rect x="14" y="14" width="7" height="7" rx="1"></rect>',
    ],
    [
        'value' => 'Benih',
        'label' => 'Benih',
        'icon'  => '<path d="M12 22V10"></path><path d="M12 10C12 5 16 3 20 3c0 4-2 8-8 7z"></path><path d="M12 13C12 8 8 6 4 6c0 4 2 8 8 7z"></path>',
    ],
    [
        'value' => 'Pupuk',
        'label' => 'Pupuk',
        'icon'  => '<path d="M6 7h12l1 13H5L6 7z"></path><path d="M9 7V5a3 3 0 0 1 6 0v2"></path><circle cx="12" cy="13" r="2"></circle>',
    ],
    [
        'value' => 'Pestisida',
        'label' => 'Pestisida',
        'icon'  => '<path d="M10 2v4"></path><path d="M8 6h8v3l2 3v9a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1v-9l2-3V6z"></path><path d="M14 4h4"></path>',
    ],
    [
        'value' => 'Alat',
        'label' => 'Alat',
        'icon'  => '<path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"></path>',
    ],
];
?>
<nav class="sp-category-bar" aria-label="Filter kategori produk">
  <div class="sp-container sp-category-scroll">
    <?php foreach ($categories as $cat): ?>
      <?php
        $isActive = ($category === $cat['value']);
        $params = [];
        if ($cat['value'] !== '') {
            $params['category'] = $cat['value'];
        }
        if ($q !== '') {
            $params['q'] = $q;
        }
        $href = base_url('petani/saprotan') . (! empty($params) ? '?' . http_build_query($params) : '');
      ?>
      <a
        href="<?= esc($href) ?>"
        class="sp-chip <?= $isActive ? 'is-active' : '' ?>"
        data-category-chip="<?= esc($cat['value']) ?>"
        aria-current="<?= $isActive ? 'page' : 'false' ?>"
      >
        <svg viewBox="0 0 24 24" class="sp-chip-icon" aria-hidden="true"><?= $cat['icon'] ?></svg>
        <span><?= esc($cat['label']) ?></span>
      </a>
    <?php endforeach; ?>
  </div>
</nav>
