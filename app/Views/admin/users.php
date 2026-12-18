<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="card">
  <div class="card-header">
    <h3>Daftar Pengguna AgriLink</h3>
  </div>
  <div class="card-body">
    <div class="table-responsive">
      <table class="data-table">
        <thead>
          <tr>
            <th>Nama</th>
            <th>Username</th>
            <th>Email</th>
            <th>Peran</th>
            <th>Verifikasi KTP</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($users as $u): ?>
            <tr>
              <td><strong><?= esc($u['nama_lengkap']) ?></strong></td>
              <td><?= esc($u['username']) ?></td>
              <td><?= esc($u['email']) ?></td>
              <td><span class="badge badge-primary"><?= esc(strtoupper($u['role'])) ?></span></td>
              <td>
                <?php if (in_array($u['role'], ['petani', 'supplier'], true)): ?>
                  <?php
                    $vs = $u['verification_status'] ?? 'unverified';
                    $vBadge = $vs === 'verified' ? 'badge-success' : ($vs === 'pending' ? 'badge-warning' : ($vs === 'rejected' ? 'badge-danger' : 'badge-secondary'));
                  ?>
                  <span class="badge <?= $vBadge ?>"><?= esc(strtoupper($vs)) ?></span>
                  <?php if (! empty($u['ktp_image'])): ?>
                    <div style="margin-top: 0.25rem;">
                      <a href="<?= base_url($u['ktp_image']) ?>" target="_blank" style="font-size: 0.78rem; color: var(--primary-600);">Lihat KTP</a>
                    </div>
                  <?php endif; ?>
                  <?php if ($vs === 'pending' || $vs === 'rejected'): ?>
                    <div style="display: flex; gap: 0.25rem; margin-top: 0.35rem; flex-wrap: wrap;">
                      <form action="<?= base_url('admin/users/verify/' . $u['id']) ?>" method="post" style="display:inline;">
                        <?= csrf_field() ?>
                        <input type="hidden" name="verification_status" value="verified">
                        <button type="submit" class="btn btn-primary btn-sm">Verifikasi</button>
                      </form>
                      <form action="<?= base_url('admin/users/verify/' . $u['id']) ?>" method="post" style="display:inline;">
                        <?= csrf_field() ?>
                        <input type="hidden" name="verification_status" value="rejected">
                        <input type="hidden" name="verification_notes" value="Foto KTP tidak jelas atau tidak valid.">
                        <button type="submit" class="btn btn-outline btn-sm">Tolak</button>
                      </form>
                    </div>
                  <?php endif; ?>
                <?php else: ?>
                  <span style="font-size: 0.8rem; color: var(--slate-400);">-</span>
                <?php endif; ?>
              </td>
              <td>
                <span class="badge <?= $u['status'] === 'active' ? 'badge-success' : 'badge-danger' ?>">
                  <?= esc($u['status']) ?>
                </span>
              </td>
              <td>
                <?php if ((int) $u['id'] !== (int) session()->get('user_id')): ?>
                  <form action="<?= base_url('admin/users/toggle/' . $u['id']) ?>" method="post" style="display:inline;">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-outline btn-sm">
                      <?= $u['status'] === 'active' ? 'Tangguhkan' : 'Aktifkan' ?>
                    </button>
                  </form>
                <?php else: ?>
                  <span style="font-size: 0.8rem; color: var(--slate-400);">Akun Anda</span>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
