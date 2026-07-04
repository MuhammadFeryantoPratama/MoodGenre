<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="admin-table">
  <div class="table-header">
    <h5><i class="bi bi-clipboard-data me-2"></i>Daftar Hasil Tes</h5>
  </div>
  <div class="table-responsive">
    <table class="table table-hover align-middle">
      <thead>
        <tr>
          <th>Tanggal</th>
          <th>Nama Pengguna</th>
          <th>Kategori</th>
          <th>Hasil Kepribadian</th>
          <th>Skor</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($results)): ?>
          <tr>
            <td colspan="5" class="text-center py-4 text-muted">Belum ada hasil tes.</td>
          </tr>
        <?php else: ?>
          <?php foreach ($results as $r): ?>
            <tr>
              <td>
                <span class="d-block fw-semibold"><?= date('d M Y', strtotime($r['created_at'])) ?></span>
                <span class="small text-muted"><?= date('H:i', strtotime($r['created_at'])) ?></span>
              </td>
              <td>
                <div class="fw-semibold text-dark"><?= esc($r['user_name']) ?></div>
                <div class="small text-muted"><?= esc($r['user_email']) ?></div>
              </td>
              <td><span class="badge bg-secondary text-capitalize px-3 py-2 rounded-pill"><?= esc($r['media_type']) ?></span></td>
              <td>
                <div class="d-flex align-items-center">
                  <i class="bi <?= esc($r['icon']) ?> me-2 fs-5" style="color: #212529;"></i> 
                  <span class="fw-bold" style="color: #212529;"><?= esc($r['type_name']) ?></span>
                </div>
              </td>
              <td><span class="badge bg-primary rounded-pill"><?= esc($r['total_score']) ?></span></td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?= $this->endSection() ?>


