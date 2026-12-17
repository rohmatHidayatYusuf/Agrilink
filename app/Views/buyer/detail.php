<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
$img    = trim((string) ($item['image_path'] ?? ''));
$imgUrl = $img !== '' ? (str_starts_with($img, 'http') ? $img : base_url($img)) : '';
$avail  = (float) ($item['quantity_available'] ?? 0);
$canBuy = ($item['status'] === 'active' && $avail > 0);
?>
<div class="container-fluid" style="max-width: 980px; margin: 0 auto;">
  <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
    <a href="<?= base_url('buyer/katalog') ?>" class="btn btn-secondary">&larr; Kembali ke Katalog</a>
    <a href="<?= base_url('buyer/keranjang') ?>" class="btn btn-primary" style="background:#15803d;border-color:#15803d;">
      Keranjang (<?= (int) ($cartCount ?? 0) ?>)
    </a>
  </div>

  <?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success mb-3"><?= esc(session()->getFlashdata('success')) ?></div>
  <?php endif; ?>
  <?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger mb-3"><?= esc(session()->getFlashdata('error')) ?></div>
  <?php endif; ?>

  <div class="card" style="border-radius:12px;border:1px solid #e5e7eb;padding:24px;background:#fff;">
    <div style="display:grid;grid-template-columns:1fr 1.2fr;gap:24px;align-items:start;">
      <div>
        <?php if ($imgUrl !== ''): ?>
          <img src="<?= esc($imgUrl) ?>" alt="<?= esc($item['title']) ?>" style="width:100%;max-height:360px;object-fit:cover;border-radius:10px;border:1px solid #e5e7eb;">
        <?php else: ?>
          <div style="width:100%;height:300px;background:#f0fdf4;border:1px solid #bbf7d0;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:48px;font-weight:800;color:#15803d;">
            <?= esc(mb_strtoupper(mb_substr($item['commodity'] ?? 'P', 0, 2))) ?>
          </div>
        <?php endif; ?>
      </div>

      <div>
        <span class="badge badge-success" style="margin-bottom:8px;"><?= esc($item['commodity']) ?></span>
        <h2 style="margin:0 0 8px;font-size:24px;color:#111827;"><?= esc($item['title']) ?></h2>
        <div style="font-size:14px;color:#4b5563;margin-bottom:14px;">
          Petani Penjual: <strong><?= esc($item['seller_name']) ?></strong>
          <?php if (! empty($item['location']) || ! empty($item['storage_location'])): ?>
            &bull; Lokasi: <strong><?= esc($item['location'] ?: $item['storage_location']) ?></strong>
          <?php endif; ?>
        </div>

        <div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:10px;padding:14px;margin-bottom:16px;">
          <div style="font-size:26px;font-weight:800;color:#15803d;">
            Rp <?= number_format((float) $item['price_per_unit'], 0, ',', '.') ?>
            <span style="font-size:14px;font-weight:500;">/ <?= esc($item['unit']) ?></span>
          </div>
          <div style="font-size:13px;color:#166534;margin-top:6px;">
            Stok Tersedia: <strong><?= number_format($avail, 2, ',', '.') ?> <?= esc($item['unit']) ?></strong>
            &bull; Minimal Pembelian: <strong><?= number_format((float) $item['min_order'], 2, ',', '.') ?> <?= esc($item['unit']) ?></strong>
          </div>
        </div>

        <div style="margin-bottom:16px;font-size:14px;color:#374151;">
          <strong>Deskripsi &amp; Kualitas Hasil Panen:</strong>
          <p style="margin:6px 0 0;line-height:1.5;"><?= nl2br(esc($item['description'] ?: 'Hasil panen segar langsung dari petani.')) ?></p>
          <?php if (! empty($item['quality_notes'])): ?>
            <div style="margin-top:6px;font-size:13px;color:#4b5563;">Catatan Kualitas: <?= esc($item['quality_notes']) ?></div>
          <?php endif; ?>
          <?php if (! empty($item['harvest_date'])): ?>
            <div style="margin-top:4px;font-size:13px;color:#4b5563;">Tanggal Panen: <?= esc(date('d M Y', strtotime($item['harvest_date']))) ?></div>
          <?php endif; ?>
        </div>

        <?php if ($canBuy): ?>
          <form action="<?= base_url('buyer/keranjang/add') ?>" method="post" style="display:grid;gap:12px;">
            <?= csrf_field() ?>
            <input type="hidden" name="harvest_listing_id" value="<?= (int) $item['id'] ?>">

            <div class="form-group">
              <label class="form-label">Jumlah Pembelian (<?= esc($item['unit']) ?>) *</label>
              <input type="number" step="0.01" min="<?= (float) $item['min_order'] ?>" max="<?= $avail ?>" name="quantity" class="form-control" value="<?= (float) $item['min_order'] ?>" required>
            </div>

            <div style="display:flex;gap:10px;flex-wrap:wrap;">
              <button type="submit" class="btn btn-secondary" style="flex:1;">+ Tambah ke Keranjang</button>
              <button type="submit" name="buy_now" value="1" class="btn btn-primary" style="flex:1;background:#15803d;border-color:#15803d;">Beli Langsung</button>
            </div>
          </form>
        <?php else: ?>
          <div class="alert alert-danger">Produk saat ini tidak tersedia atau stok sudah habis.</div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<div class="card" style="margin-top: 1.25rem;">
  <div class="card-header">
    <h3>Spesifikasi &amp; Deskripsi Produk</h3>
  </div>
  <div class="card-body">
    <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(220px, 1fr));gap:12px;margin-bottom:1.25rem;padding-bottom:1.25rem;border-bottom:1px solid var(--slate-200);">
      <div>
        <div style="font-size:0.75rem;color:var(--slate-500);">Komoditas</div>
        <div style="font-weight:600;color:var(--slate-900);"><?= esc($item['commodity'] ?? '-') ?></div>
      </div>
      <div>
        <div style="font-size:0.75rem;color:var(--slate-500);">Petani Penjual</div>
        <div style="font-weight:600;color:var(--slate-900);"><?= esc($item['seller_name'] ?? '-') ?></div>
      </div>
      <?php if (! empty($item['location'])): ?>
        <div>
          <div style="font-size:0.75rem;color:var(--slate-500);">Lokasi</div>
          <div style="font-weight:600;color:var(--slate-900);"><?= esc($item['location']) ?></div>
        </div>
      <?php endif; ?>
      <?php if (! empty($item['harvest_date'])): ?>
        <div>
          <div style="font-size:0.75rem;color:var(--slate-500);">Tanggal Panen</div>
          <div style="font-weight:600;color:var(--slate-900);"><?= esc($item['harvest_date']) ?></div>
        </div>
      <?php endif; ?>
      <?php if (! empty($item['quality_notes'])): ?>
        <div>
          <div style="font-size:0.75rem;color:var(--slate-500);">Kualitas / Grade</div>
          <div style="font-weight:600;color:var(--slate-900);"><?= esc($item['quality_notes']) ?></div>
        </div>
      <?php endif; ?>
      <div>
        <div style="font-size:0.75rem;color:var(--slate-500);">Satuan &amp; Minimal Order</div>
        <div style="font-weight:600;color:var(--slate-900);"><?= number_format((float) ($item['min_order'] ?? 1), 2, ',', '.') ?> <?= esc($item['unit'] ?? 'kg') ?></div>
      </div>
    </div>

    <div>
      <h4 style="font-size:0.9rem;font-weight:700;color:var(--slate-800);margin-bottom:0.5rem;">Deskripsi Produk</h4>
      <p style="font-size:0.875rem;color:var(--slate-600);line-height:1.6;margin:0;">
        <?= ! empty($item['description']) ? nl2br(esc($item['description'])) : 'Tidak ada deskripsi tambahan dari petani.' ?>
      </p>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
