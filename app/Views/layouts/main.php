<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title><?= esc($title ?? 'MoodGenre') ?></title>
  <meta name="description" content="Temukan tipe kepribadianmu berdasarkan genre tontonan favoritmu - Anime, Film, atau Drama">

  <!-- Favicons -->
  <link href="<?= base_url('assets/img/icon.png') ?>" rel="icon">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700;900&family=Poppins:wght@300;400;500;600;700;800;900&family=Nunito:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="<?= base_url('assets/vendor/bootstrap/css/bootstrap.min.css') ?>" rel="stylesheet">
  <link href="<?= base_url('assets/vendor/bootstrap-icons/bootstrap-icons.css') ?>" rel="stylesheet">
  <link href="<?= base_url('assets/vendor/aos/aos.css') ?>" rel="stylesheet">
  <link href="<?= base_url('assets/vendor/glightbox/css/glightbox.min.css') ?>" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="<?= base_url('assets/css/main.css') ?>" rel="stylesheet">
</head>

<body class="index-page">

  <header id="header" class="header d-flex align-items-center fixed-top">
    <div class="container-fluid container-xl position-relative d-flex align-items-center">

      <a href="<?= base_url('/') ?>" class="logo d-flex align-items-center me-auto">
        <h1 class="sitename">
          <img src="<?= base_url('assets/img/icon.png') ?>" alt="icon-MoodGenre" style="width: 35px; margin-top: -8px;">
          MoodGenre</h1>
      </a>

      <nav id="navmenu" class="navmenu order-3 order-xl-2">
        <ul>
          <li><a href="<?= base_url('/') ?>" class="<?= uri_string() === '' ? 'active' : '' ?>">Beranda</a></li>
          <?php if (session()->get('isLoggedIn')): ?>
            <li><a href="<?= base_url('/test') ?>" class="<?= str_starts_with(uri_string(), 'test') ? 'active' : '' ?>">Mulai Tes</a></li>
            <li><a href="<?= base_url('/history') ?>" class="<?= uri_string() === 'history' ? 'active' : '' ?>">Riwayat</a></li>
            <li><a href="<?= base_url('/profile') ?>" class="<?= uri_string() === 'profile' ? 'active' : '' ?>">Profil</a></li>
            <?php if (session()->get('role') === 'admin'): ?>
              <li><a href="<?= base_url('/admin') ?>">Admin</a></li>
            <?php endif; ?>
            <li class="d-xl-none"><a href="<?= base_url('/logout') ?>" style="color: #a02020;"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
          <?php else: ?>
            <li class="d-xl-none border-top mt-2 pt-2"><a href="<?= base_url('/login') ?>"><i class="bi bi-box-arrow-in-right me-2"></i>Login</a></li>
          <?php endif; ?>
        </ul>
        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
      </nav>

      <?php if (session()->get('isLoggedIn')): ?>
        <div class="d-flex align-items-center ms-auto ms-xl-4 me-3 me-xl-0 order-2 order-xl-3">
          <span class="text-muted small fw-semibold me-xl-3">Halo, <?= esc(session()->get('userName')) ?>!👋</span>
          <a class="btn-getstarted d-none d-xl-block" href="<?= base_url('/logout') ?>"><i class="bi bi-box-arrow-right me-1"></i>Logout</a>
        </div>
      <?php else: ?>
        <a class="btn-getstarted d-none d-xl-block ms-4 order-2 order-xl-3" href="<?= base_url('/login') ?>"><i class="bi bi-box-arrow-in-right me-1"></i>Login</a>
      <?php endif; ?>

    </div>
  </header>

  <main class="main">
    <?= $this->renderSection('content') ?>
  </main>

  <footer id="footer" class="footer">
    <div class="container copyright text-center mt-4">
      <p>© <span>2026</span> <strong class="px-1 sitename">MoodGenre</strong> <span>- Tes Kepribadian Berdasarkan Genre Tontonan</span></p>
      <div class="credits">
        by <strong>Rave</strong>
      </div>
    </div>
  </footer>

  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Vendor JS Files -->
  <script src="<?= base_url('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
  <script src="<?= base_url('assets/vendor/aos/aos.js') ?>"></script>
  <script src="<?= base_url('assets/vendor/glightbox/js/glightbox.min.js') ?>"></script>
  <script src="<?= base_url('assets/vendor/purecounter/purecounter_vanilla.js') ?>"></script>

  <!-- Main JS File -->
  <script src="<?= base_url('assets/js/main.js') ?>"></script>

  <?= $this->renderSection('scripts') ?>

</body>
</html>
