<?= $this->extend('layouts/auth') ?>

<?= $this->section('content') ?>
<div class="auth-card">
  <div class="logo-area">
    <h2>
      <img src="<?= base_url('assets/img/icon.png') ?>" alt="icon-MoodGenre" style="width: 35px; margin-top: -8px;">
      MoodGenre
    </h2>
    <p>Masuk ke akunmu</p>
  </div>

  <?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success">
      <i class="bi bi-check-circle me-1"></i><?= session()->getFlashdata('success') ?>
    </div>
  <?php endif; ?>

  <?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger">
      <i class="bi bi-exclamation-circle me-1"></i><?= session()->getFlashdata('error') ?>
    </div>
  <?php endif; ?>

  <form action="<?= base_url('/login') ?>" method="POST">
    <?= csrf_field() ?>

    <div class="mb-3">
      <div class="form-floating">
        <input type="email" class="form-control" id="email" name="email" placeholder="Email" value="<?= old('email') ?>" required>
        <label for="email"><i class="bi bi-envelope me-1"></i>Email</label>
      </div>
    </div>

    <div class="mb-4">
      <div class="form-floating">
        <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
        <label for="password"><i class="bi bi-lock me-1"></i>Password</label>
      </div>
    </div>

    <button type="submit" class="btn btn-auth mb-3">
      <i class="bi bi-box-arrow-in-right me-1"></i>Masuk
    </button>

    <p class="text-center text-muted mb-0" style="font-size: 0.88rem;">
      Belum punya akun? <a href="<?= base_url('/register') ?>" class="auth-link">Daftar di sini</a>
    </p>
  </form>
</div>
<?= $this->endSection() ?>
