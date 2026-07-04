<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<section class="section bg-light" style="padding-top: 120px; min-height: 100vh;">
  <div class="container" data-aos="fade-up">

    <div class="row justify-content-center">
      <div class="col-lg-10">

        <div class="card border-0 shadow-sm" style="border-radius: 20px; overflow: hidden;">
          <div class="card-header bg-white py-4 d-flex align-items-center justify-content-between" style="border-bottom: 1px solid #f0f0f0;">
            <div>
              <h4 class="mb-0 fw-bold" style="color: #212529;"><i class="bi bi-clock-history me-2"></i>Riwayat Tes</h4>
              <p class="text-muted mb-0 small mt-1">Daftar kepribadian yang pernah kamu dapatkan</p>
            </div>
            <a href="<?= base_url('/test') ?>" class="btn btn-sm px-3 py-2" style="background: rgba(160, 32, 32, 0.1); color: #a02020; border-radius: 8px; font-weight: 600;">
              <i class="bi bi-plus-lg me-1"></i>Tes Baru
            </a>
          </div>

          <div class="card-body p-0">
            <?php if (empty($results)): ?>
              <div class="text-center py-5">
                <i class="bi bi-inbox text-muted" style="font-size: 4rem; opacity: 0.5;"></i>
                <h5 class="mt-3 text-muted">Belum ada riwayat tes</h5>
                <p class="text-muted small">Ayo mulai tes pertamamu sekarang!</p>
                <a href="<?= base_url('/test') ?>" class="btn btn-primary mt-2" style="border-radius: 12px; background: linear-gradient(135deg, #a02020 0%, #212529 100%); border: none;">Mulai Tes</a>
              </div>
            <?php else: ?>
              <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                  <thead class="table-light">
                    <tr>
                      <th class="px-4 py-3" style="font-weight: 600; color: #666;">Tanggal</th>
                      <th class="py-3" style="font-weight: 600; color: #666;">Kategori</th>
                      <th class="py-3" style="font-weight: 600; color: #666;">Tipe Kepribadian</th>
                      <th class="text-end px-4 py-3" style="font-weight: 600; color: #666;">Aksi</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php foreach ($results as $result): ?>
                      <tr>
                        <td class="px-4 py-3">
                          <div class="d-flex align-items-center">
                            <div class="bg-light rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                              <i class="bi bi-calendar-event text-primary"></i>
                            </div>
                            <div>
                              <span class="d-block fw-semibold text-dark"><?= date('d M Y', strtotime($result['created_at'])) ?></span>
                              <span class="small text-muted"><?= date('H:i', strtotime($result['created_at'])) ?></span>
                            </div>
                          </div>
                        </td>
                        <td class="py-3">
                          <span class="badge bg-secondary rounded-pill fw-normal px-3 py-2 text-capitalize">
                            <?= esc($result['media_type']) ?>
                          </span>
                        </td>
                        <td class="py-3">
                          <div class="d-flex align-items-center">
                            <i class="bi <?= esc($result['icon']) ?> fs-4 me-2" style="color: #212529;"></i>
                            <span class="fw-bold" style="color: #212529;"><?= esc($result['type_name']) ?></span>
                          </div>
                        </td>
                        <td class="text-end px-4 py-3">
                          <a href="<?= base_url('/test/result/' . $result['id']) ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                            Lihat Detail
                          </a>
                        </td>
                      </tr>
                    <?php endforeach; ?>
                  </tbody>
                </table>
              </div>
            <?php endif; ?>
          </div>
        </div>

      </div>
    </div>

  </div>
</section>

<?= $this->endSection() ?>


