<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<section class="section" style="padding-top: 120px;">
  <div class="container" data-aos="fade-up">

    <div class="section-title text-center mb-5">
      <h2>Pilih Kategori</h2>
      <p>Tontonan apa yang paling sering kamu nikmati?</p>
    </div>

    <?php if (session()->getFlashdata('error')): ?>
      <div class="alert alert-danger alert-dismissible fade show text-center" role="alert" style="border-radius: 12px; max-width: 600px; margin: 0 auto 30px;">
        <i class="bi bi-exclamation-circle me-1"></i><?= session()->getFlashdata('error') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    <?php endif; ?>

    <div class="row gy-4 justify-content-center">

      <!-- Anime Card -->
      <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
        <div class="card h-100 border-0 shadow-sm category-card" style="border-radius: 20px; overflow: hidden; transition: transform 0.3s, box-shadow 0.3s;">
          <div class="card-body text-center p-5">
            <div class="mb-4">
              <span style="font-size: 4rem; display: block; margin-bottom: 10px;">🌸</span>
              <h3 class="fw-bold" style="color: #212529;">Anime</h3>
            </div>
            <p class="text-muted mb-4">
              Dari shounen action yang memacu adrenalin hingga slice of life yang menenangkan hati.
            </p>
            <a href="<?= base_url('/test/start/anime') ?>" class="btn btn-primary w-100 py-3" style="border-radius: 12px; background: linear-gradient(135deg, #a02020 0%, #212529 100%); border: none; font-weight: 600;">
              Mulai Tes Anime <i class="bi bi-arrow-right ms-1"></i>
            </a>
          </div>
        </div>
      </div>

      <!-- Film Card -->
      <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
        <div class="card h-100 border-0 shadow-sm category-card" style="border-radius: 20px; overflow: hidden; transition: transform 0.3s, box-shadow 0.3s;">
          <div class="card-body text-center p-5">
            <div class="mb-4">
              <span style="font-size: 4rem; display: block; margin-bottom: 10px;">🍿</span>
              <h3 class="fw-bold" style="color: #212529;">Film</h3>
            </div>
            <p class="text-muted mb-4">
              Hollywood blockbusters, indie films, hingga mahakarya sinematik yang tak terlupakan.
            </p>
            <a href="<?= base_url('/test/start/film') ?>" class="btn btn-primary w-100 py-3" style="border-radius: 12px; background: linear-gradient(135deg, #a02020 0%, #212529 100%); border: none; font-weight: 600;">
              Mulai Tes Film <i class="bi bi-arrow-right ms-1"></i>
            </a>
          </div>
        </div>
      </div>

      <!-- Drama Card -->
      <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
        <div class="card h-100 border-0 shadow-sm category-card" style="border-radius: 20px; overflow: hidden; transition: transform 0.3s, box-shadow 0.3s;">
          <div class="card-body text-center p-5">
            <div class="mb-4">
              <span style="font-size: 4rem; display: block; margin-bottom: 10px;">📺</span>
              <h3 class="fw-bold" style="color: #212529;">Drama</h3>
            </div>
            <p class="text-muted mb-4">
              Drakor, dorama, atau drama serial yang bikin kamu rela begadang untuk marathon.
            </p>
            <a href="<?= base_url('/test/start/drama') ?>" class="btn btn-primary w-100 py-3" style="border-radius: 12px; background: linear-gradient(135deg, #a02020 0%, #212529 100%); border: none; font-weight: 600;">
              Mulai Tes Drama <i class="bi bi-arrow-right ms-1"></i>
            </a>
          </div>
        </div>
      </div>

    </div>

  </div>
</section>

<style>
  .category-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 15px 35px rgba(0,0,0,0.1) !important;
  }
</style>

<?= $this->endSection() ?>


