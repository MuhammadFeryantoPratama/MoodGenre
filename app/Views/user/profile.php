<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<section class="section" style="padding-top: 120px;">
  <div class="container">

    <div class="row justify-content-center">
      <div class="col-lg-8">

        <!-- Flash Messages -->
        <?php if (session()->getFlashdata('success')): ?>
          <div class="alert alert-success alert-dismissible fade show" role="alert" style="border-radius: 12px;">
            <i class="bi bi-check-circle me-1"></i><?= session()->getFlashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
          </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('errors')): ?>
          <div class="alert alert-danger alert-dismissible fade show" role="alert" style="border-radius: 12px;">
            <ul class="mb-0">
              <?php foreach (session()->getFlashdata('errors') as $err): ?>
                <li><?= esc($err) ?></li>
              <?php endforeach; ?>
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
          </div>
        <?php endif; ?>

        <div class="card border-0 shadow-sm" style="border-radius: 20px; overflow: hidden;">
          <div class="card-header text-white text-center py-4" style="background: linear-gradient(135deg, #a02020 0%, #212529 100%); border: none;">
            <h3 class="mb-1 fw-bold"><i class="bi bi-person-circle me-2"></i>Profil Saya</h3>
            <p class="mb-0 opacity-75">Kelola informasi akunmu</p>
          </div>

          <div class="card-body p-4 p-lg-5">
            <form action="<?= base_url('/profile/update') ?>" method="POST">
              <?= csrf_field() ?>

              <div class="mb-4">
                <label for="name" class="form-label fw-semibold">Nama Lengkap</label>
                <input type="text" class="form-control" id="name" name="name" value="<?= esc($user['name']) ?>" required
                       style="border-radius: 10px; padding: 12px 16px; border: 2px solid #e8e8e8;">
              </div>

              <div class="mb-4">
                <label for="email" class="form-label fw-semibold">Email</label>
                <input type="email" class="form-control" id="email" name="email" value="<?= esc($user['email']) ?>" required
                       style="border-radius: 10px; padding: 12px 16px; border: 2px solid #e8e8e8;">
              </div>

              <hr class="my-4">

              <p class="text-muted small mb-3">
                <i class="bi bi-info-circle me-1"></i>Kosongkan jika tidak ingin mengubah password.
              </p>

              <div class="mb-4">
                <label for="password" class="form-label fw-semibold">Password Baru</label>
                <input type="password" class="form-control" id="password" name="password" placeholder="Minimal 6 karakter"
                       style="border-radius: 10px; padding: 12px 16px; border: 2px solid #e8e8e8;">
              </div>

              <div class="text-center mt-4">
                <button type="submit" class="btn btn-lg px-5" style="background: linear-gradient(135deg, #a02020 0%, #212529 100%); color: #fff; border: none; border-radius: 12px; font-weight: 600;">
                  <i class="bi bi-check-lg me-1"></i>Simpan Perubahan
                </button>
              </div>
            </form>
          </div>

          <div class="card-footer bg-light text-center py-3" style="border: none;">
            <small class="text-muted">
              <i class="bi bi-calendar me-1"></i>Bergabung sejak: <?= date('d M Y', strtotime($user['created_at'])) ?>
            </small>
          </div>
        </div>

      </div>
    </div>

  </div>
</section>

<?= $this->endSection() ?>


