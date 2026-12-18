<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="card border shadow-sm">
  <div class="card-header bg-white py-3">
    <h3 class="h6 fw-bold mb-0">Daftar Pengguna AgriLink</h3>
  </div>
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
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
              <td><span class="badge text-bg-primary"><?= esc(strtoupper($u['role'])) ?></span></td>
              <td>
                <?php if (in_array($u['role'], ['petani', 'supplier'], true)): ?>
                  <?php
                    $vs = $u['verification_status'] ?? 'unverified';
                    $vBadge = $vs === 'verified' ? 'text-bg-success' : ($vs === 'pending' ? 'text-bg-warning' : ($vs === 'rejected' ? 'text-bg-danger' : 'text-bg-secondary'));
                  ?>
                  <span class="badge <?= $vBadge ?>"><?= esc(strtoupper($vs)) ?></span>
                  <?php if (! empty($u['ktp_image'])): ?>
                    <div class="mt-1">
                      <a href="<?= base_url($u['ktp_image']) ?>" target="_blank" class="small text-primary text-decoration-none">
                        <i class="bi bi-image me-1"></i>Lihat KTP
                      </a>
                    </div>
                  <?php endif; ?>
                  <?php if ($vs === 'pending' || $vs === 'rejected'): ?>
                    <div class="d-flex gap-1 mt-1 flex-wrap">
                      <form action="<?= base_url('admin/users/verify/' . $u['id']) ?>" method="post" class="d-inline">
                        <?= csrf_field() ?>
                        <input type="hidden" name="verification_status" value="verified">
                        <button type="submit" class="btn btn-primary btn-sm">Verifikasi</button>
                      </form>
                      <form action="<?= base_url('admin/users/verify/' . $u['id']) ?>" method="post" class="d-inline">
                        <?= csrf_field() ?>
                        <input type="hidden" name="verification_status" value="rejected">
                        <input type="hidden" name="verification_notes" value="Foto KTP tidak jelas atau tidak valid.">
                        <button type="submit" class="btn btn-outline-danger btn-sm">Tolak</button>
                      </form>
                    </div>
                  <?php endif; ?>
                <?php else: ?>
                  <span class="small text-secondary">-</span>
                <?php endif; ?>
              </td>
              <td>
                <span class="badge <?= $u['status'] === 'active' ? 'text-bg-success' : 'text-bg-danger' ?>">
                  <?= esc($u['status']) ?>
                </span>
              </td>
              <td>
                <?php if ((int) $u['id'] !== (int) session()->get('user_id')): ?>
                  <form action="<?= base_url('admin/users/toggle/' . $u['id']) ?>" method="post" class="d-inline">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-outline-secondary btn-sm">
                      <?= $u['status'] === 'active' ? 'Tangguhkan' : 'Aktifkan' ?>
                    </button>
                  </form>
                <?php else: ?>
                  <span class="small text-secondary">Akun Anda</span>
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
