<?php
/**
 * SearchBar Component
 *
 * Props:
 * - string $q        Current search keyword
 * - string $category Current active category
 */
$q = $q ?? '';
$category = $category ?? '';
?>
<form action="<?= base_url('petani/saprotan') ?>" method="get" class="sp-search-form" id="saprotanSearchForm" role="search">
  <?php if ($category !== ''): ?>
    <input type="hidden" name="category" value="<?= esc($category) ?>">
  <?php endif; ?>
  <div class="sp-search-box">
    <input
      type="text"
      name="q"
      id="saprotanSearchInput"
      class="sp-search-input"
      placeholder="Cari benih, pupuk, pestisida..."
      value="<?= esc($q) ?>"
      autocomplete="off"
      aria-label="Cari produk saprotan"
    >
    <?php if ($q !== ''): ?>
      <a
        href="<?= base_url('petani/saprotan' . ($category !== '' ? '?category=' . urlencode($category) : '')) ?>"
        class="sp-search-clear"
        title="Hapus pencarian"
        aria-label="Hapus pencarian"
      >&times;</a>
    <?php endif; ?>
    <button type="submit" class="sp-search-btn" aria-label="Cari Produk">
      <svg viewBox="0 0 24 24" class="sp-icon" aria-hidden="true">
        <circle cx="11" cy="11" r="8"></circle>
        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
      </svg>
    </button>
  </div>
</form>
