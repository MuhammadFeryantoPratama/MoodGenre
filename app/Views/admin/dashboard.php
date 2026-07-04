<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="row g-4 mb-4">
  <!-- Stat Card: Users -->
  <div class="col-12 col-sm-6 col-xl-3">
    <div class="stat-card">
      <div class="d-flex align-items-center justify-content-between mb-3">
        <h6 class="stat-label mb-0">Total Pengguna</h6>
        <div class="stat-icon" style="background: rgba(128, 0, 0, 0.1); color: #800000;">
          <i class="bi bi-people"></i>
        </div>
      </div>
      <div class="stat-number"><?= $totalUsers ?></div>
    </div>
  </div>

  <!-- Stat Card: Tests -->
  <div class="col-12 col-sm-6 col-xl-3">
    <div class="stat-card">
      <div class="d-flex align-items-center justify-content-between mb-3">
        <h6 class="stat-label mb-0">Total Tes</h6>
        <div class="stat-icon" style="background: rgba(46, 202, 106, 0.1); color: #2eca6a;">
          <i class="bi bi-clipboard-data"></i>
        </div>
      </div>
      <div class="stat-number"><?= $totalTests ?></div>
    </div>
  </div>

  <!-- Stat Card: Questions -->
  <div class="col-12 col-sm-6 col-xl-3">
    <div class="stat-card">
      <div class="d-flex align-items-center justify-content-between mb-3">
        <h6 class="stat-label mb-0">Total Pertanyaan</h6>
        <div class="stat-icon" style="background: rgba(255, 119, 29, 0.1); color: #ff771d;">
          <i class="bi bi-question-square"></i>
        </div>
      </div>
      <div class="stat-number"><?= $totalQuestions ?></div>
    </div>
  </div>

  <!-- Stat Card: Personality Types -->
  <div class="col-12 col-sm-6 col-xl-3">
    <div class="stat-card">
      <div class="d-flex align-items-center justify-content-between mb-3">
        <h6 class="stat-label mb-0">Tipe Kepribadian</h6>
        <div class="stat-icon" style="background: rgba(160, 32, 32, 0.1); color: #a02020;">
          <i class="bi bi-star"></i>
        </div>
      </div>
      <div class="stat-number"><?= $totalTypes ?></div>
    </div>
  </div>
</div>

<!-- Recent Results -->
<div class="admin-table">
  <div class="table-header">
    <h5><i class="bi bi-clock-history me-2"></i>Hasil Tes Terbaru</h5>
    <a href="<?= base_url('admin/results') ?>" class="btn btn-sm btn-outline-secondary">Lihat Semua</a>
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
        <?php if (empty($recentResults)): ?>
          <tr>
            <td colspan="5" class="text-center py-4 text-muted">Belum ada hasil tes.</td>
          </tr>
        <?php else: ?>
          <?php foreach ($recentResults as $r): ?>
            <tr>
              <td><?= date('d M Y H:i', strtotime($r['created_at'])) ?></td>
              <td><?= esc($r['user_name']) ?></td>
              <td><span class="badge bg-secondary text-capitalize"><?= esc($r['media_type']) ?></span></td>
              <td>
                <i class="bi <?= esc($r['icon']) ?> me-1 text-primary"></i> 
                <strong><?= esc($r['type_name']) ?></strong>
              </td>
              <td><?= esc($r['total_score']) ?></td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?= $this->endSection() ?>

