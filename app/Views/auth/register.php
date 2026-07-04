<?= $this->extend('layouts/auth') ?>

<?= $this->section('content') ?>
<div class="auth-card">
  <div class="logo-area">
    <h2>
      <img src="<?= base_url('assets/img/icon.png') ?>" alt="icon-MoodGenre" style="width: 35px; margin-top: -8px;">
      MoodGenre
    </h2>
    <p>Buat akun baru</p>
  </div>

  <?php if (session()->getFlashdata('errors')): ?>
    <div class="alert alert-danger">
      <ul class="mb-0" style="padding-left: 16px;">
        <?php foreach (session()->getFlashdata('errors') as $err): ?>
          <li><?= esc($err) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <form action="<?= base_url('/register') ?>" method="POST">
    <?= csrf_field() ?>

    <div class="mb-3">
      <div class="form-floating">
        <input type="text" class="form-control" id="name" name="name" placeholder="Nama Lengkap" value="<?= old('name') ?>" required>
        <label for="name"><i class="bi bi-person me-1"></i>Nama Lengkap</label>
      </div>
    </div>

    <div class="mb-3">
      <div class="form-floating">
        <input type="email" class="form-control" id="email" name="email" placeholder="Email" value="<?= old('email') ?>" required>
        <label for="email"><i class="bi bi-envelope me-1"></i>Email</label>
      </div>
    </div>

    <div class="mb-3">
      <div class="form-floating">
        <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
        <label for="password"><i class="bi bi-lock me-1"></i>Password</label>
      </div>
    </div>

    <div class="mb-4">
      <div class="form-floating">
        <input type="password" class="form-control" id="confirm_password" name="confirm_password" placeholder="Konfirmasi Password" required>
        <label for="confirm_password"><i class="bi bi-lock-fill me-1"></i>Konfirmasi Password</label>
      </div>
    </div>

    <button type="submit" class="btn btn-auth mb-3">
      <i class="bi bi-person-plus me-1"></i>Daftar
    </button>

    <p class="text-center text-muted mb-0" style="font-size: 0.88rem;">
      Sudah punya akun? <a href="<?= base_url('/login') ?>" class="auth-link">Login di sini</a>
    </p>
  </form>
</div>
<?= $this->endSection() ?>
