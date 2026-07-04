<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="row">
  <div class="col-md-4 mb-4">
    <!-- User Card -->
    <div class="card border-0 shadow-sm text-center">
      <div class="card-body p-4">
        <div class="bg-light rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 80px; height: 80px;">
          <i class="bi bi-person-fill text-secondary" style="font-size: 3rem;"></i>
        </div>
        <h5 class="fw-bold mb-1"><?= esc($user['name']) ?></h5>
        <p class="text-muted mb-2"><?= esc($user['email']) ?></p>
        
        <div class="mb-3">
          <?php if ($user['role'] === 'admin'): ?>
            <span class="badge bg-danger px-3 py-2">Admin</span>
          <?php else: ?>
            <span class="badge bg-info px-3 py-2">User</span>
          <?php endif; ?>
        </div>

        <p class="text-muted small mb-0">
          <i class="bi bi-calendar3 me-1"></i> Bergabung sejak:<br>
          <?= date('d F Y', strtotime($user['created_at'])) ?>
        </p>
      </div>
      <div class="card-footer bg-white py-3 border-0">
        <div class="d-flex justify-content-center gap-2">
            <a href="<?= base_url('admin/users/edit/' . $user['id']) ?>" class="btn btn-sm btn-outline-primary">
                <i class="bi bi-pencil me-1"></i>Edit Profil
            </a>
        </div>
      </div>
    </div>
  </div>

  <div class="col-md-8 mb-4">
    <!-- Test History Card -->
    <div class="card border-0 shadow-sm">
      <div class="card-header bg-white py-3">
        <h5 class="mb-0"><i class="bi bi-clock-history me-2"></i>Riwayat Tes Kepribadian</h5>
      </div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
              <tr>
                <th class="ps-4">Tanggal Tes</th>
                <th>Kategori Media</th>
                <th>Hasil Kepribadian</th>
                <th>Skor</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($results)): ?>
                <tr>
                  <td colspan="4" class="text-center py-4 text-muted">
                    <i class="bi bi-emoji-frown me-2"></i>Pengguna ini belum pernah mengambil tes.
                  </td>
                </tr>
              <?php else: ?>
                <?php foreach ($results as $result): ?>
                  <tr>
                    <td class="ps-4">
                        <?= date('d M Y', strtotime($result['created_at'])) ?><br>
                        <small class="text-muted"><?= date('H:i', strtotime($result['created_at'])) ?></small>
                    </td>
                    <td>
                      <span class="badge bg-secondary text-uppercase"><?= esc($result['media_type']) ?></span>
                    </td>
                    <td>
                      <div class="d-flex align-items-center">
                        <i class="bi <?= esc($result['icon']) ?> fs-5 text-warning me-2"></i>
                        <span class="fw-semibold"><?= esc($result['type_name']) ?></span>
                      </div>
                    </td>
                    <td>
                        <span class="fw-bold"><?= esc($result['total_score']) ?></span> Poin
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
    
    <div class="mt-3">
        <a href="<?= base_url('admin/users') ?>" class="btn btn-light shadow-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Pengguna
        </a>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
