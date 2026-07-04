<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<!-- Hero Section -->
<section id="hero" class="hero section">
  <div class="container">
    <div class="row gy-4">
      <div class="col-lg-6 order-2 order-lg-1 d-flex flex-column justify-content-center">
        <h1 data-aos="fade-up">Temukan Kepribadianmu dari Tontonan Favoritmu! 🎬</h1>
        <p data-aos="fade-up" data-aos-delay="100">
          Pilih genre Anime, Film, atau Drama favoritmu, jawab pertanyaan seru, dan temukan tipe kepribadianmu! Apakah kamu seorang Petualang, Romantis, atau Pemimpin?
        </p>
        <div class="d-flex flex-column flex-md-row" data-aos="fade-up" data-aos-delay="200">
          <?php if (session()->get('isLoggedIn')): ?>
            <a href="<?= base_url('/test') ?>" class="btn-get-started">Mulai Tes Sekarang <i class="bi bi-arrow-right"></i></a>
          <?php else: ?>
            <a href="<?= base_url('/register') ?>" class="btn-get-started">Daftar Gratis <i class="bi bi-arrow-right"></i></a>
            <a href="<?= base_url('/login') ?>" class="btn-watch-video d-flex align-items-center justify-content-center ms-0 ms-md-4 mt-4 mt-md-0">
              <i class="bi bi-box-arrow-in-right"></i><span>Login</span>
            </a>
          <?php endif; ?>
        </div>
      </div>
      <div class="col-lg-6 order-1 order-lg-2 hero-img" data-aos="zoom-out">
        <img src="<?= base_url('assets/img/ayano.png') ?>" class="img-fluid animated" alt="MoodGenre Illustration" style="max-width: 37%; margin: 0 auto; display: block;">
      </div>
    </div>
  </div>
</section>

<!-- Stats Section -->
<section id="stats" class="stats section">
  <div class="container" data-aos="fade-up" data-aos-delay="100">
    <div class="row gy-4">
      <div class="col-lg-4 col-md-4">
        <div class="stats-item d-flex align-items-center w-100 h-100">
          <i class="bi bi-people color-blue flex-shrink-0" style="color: #800000;"></i>
          <div>
            <span class="purecounter" data-purecounter-start="0" data-purecounter-end="<?= $totalUsers ?>" data-purecounter-duration="1"><?= $totalUsers ?></span>
            <p>Pengguna Terdaftar</p>
          </div>
        </div>
      </div>
      <div class="col-lg-4 col-md-4">
        <div class="stats-item d-flex align-items-center w-100 h-100">
          <i class="bi bi-clipboard-check color-green flex-shrink-0" style="color: #52c41a;"></i>
          <div>
            <span class="purecounter" data-purecounter-start="0" data-purecounter-end="<?= $totalTests ?>" data-purecounter-duration="1"><?= $totalTests ?></span>
            <p>Tes Dilakukan</p>
          </div>
        </div>
      </div>
      <div class="col-lg-4 col-md-4">
        <div class="stats-item d-flex align-items-center w-100 h-100">
          <i class="bi bi-film color-orange flex-shrink-0" style="color: #ff771d;"></i>
          <div>
            <span class="purecounter" data-purecounter-start="0" data-purecounter-end="3" data-purecounter-duration="1">3</span>
            <p>Kategori Tontonan</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- About Section -->
<section id="about" class="about section">
  <div class="container" data-aos="fade-up">
    <div class="row gx-0">
      <div class="col-lg-6 d-flex flex-column justify-content-center" data-aos="fade-up" data-aos-delay="200">
        <div class="content">
          <h3>Tentang MoodGenre</h3>
          <h2>Tes kepribadian unik berdasarkan selera tontonanmu.</h2>
          <p>
            MoodGenre menganalisis preferensi genre tontonanmu — Anime, Film, atau Drama — untuk mengungkap tipe kepribadianmu. Setiap orang memiliki selera tontonan yang berbeda, dan itu mencerminkan siapa dirimu sebenarnya!
          </p>
          <div class="text-center text-lg-start">
            <?php if (session()->get('isLoggedIn')): ?>
              <a href="<?= base_url('/test') ?>" class="btn-read-more d-inline-flex align-items-center justify-content-center align-self-center">
                <span>Mulai Tes</span>
                <i class="bi bi-arrow-right"></i>
              </a>
            <?php else: ?>
              <a href="<?= base_url('/register') ?>" class="btn-read-more d-inline-flex align-items-center justify-content-center align-self-center">
                <span>Daftar Sekarang</span>
                <i class="bi bi-arrow-right"></i>
              </a>
            <?php endif; ?>
          </div>
        </div>
      </div>
      <div class="col-lg-6 d-flex align-items-center" data-aos="zoom-out" data-aos-delay="200">
        <img src="<?= base_url('assets/img/whiteroom.jpg') ?>" class="img-fluid" alt="Tentang MoodGenre">
      </div>
    </div>
  </div>
</section>

<!-- Values / How It Works Section -->
<section id="values" class="values section">
  <div class="container section-title" data-aos="fade-up">
    <h2>Cara Kerja</h2>
    <p>Ikuti 3 langkah mudah berikut</p>
  </div>

  <div class="container" data-aos="fade-up">
    <div class="row gy-4">

      <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
        <div class="card h-100 border-0 shadow-sm" style="border-radius: 16px; overflow: hidden;">
          <div class="card-body text-center p-4">
            <div class="mb-3">
              <span style="font-size: 3rem;">🎬</span>
            </div>
            <h4 class="fw-bold" style="color: #212529;">1. Pilih Kategori</h4>
            <p class="text-muted">Pilih Anime, Film, atau Drama sesuai tontonan favoritmu.</p>
          </div>
        </div>
      </div>

      <div class="col-lg-4" data-aos="fade-up" data-aos-delay="200">
        <div class="card h-100 border-0 shadow-sm" style="border-radius: 16px; overflow: hidden;">
          <div class="card-body text-center p-4">
            <div class="mb-3">
              <span style="font-size: 3rem;">📝</span>
            </div>
            <h4 class="fw-bold" style="color: #212529;">2. Jawab Pertanyaan</h4>
            <p class="text-muted">Jawab 5 pertanyaan seru tentang preferensi tontonanmu.</p>
          </div>
        </div>
      </div>

      <div class="col-lg-4" data-aos="fade-up" data-aos-delay="300">
        <div class="card h-100 border-0 shadow-sm" style="border-radius: 16px; overflow: hidden;">
          <div class="card-body text-center p-4">
            <div class="mb-3">
              <span style="font-size: 3rem;">🎭</span>
            </div>
            <h4 class="fw-bold" style="color: #212529;">3. Lihat Hasilnya</h4>
            <p class="text-muted">Temukan tipe kepribadianmu dan deskripsi lengkapnya!</p>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<?= $this->endSection() ?>


