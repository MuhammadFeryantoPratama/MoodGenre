<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<section class="section" style="padding-top: 120px; min-height: 100vh;">
  <div class="container" data-aos="zoom-in">

    <div class="row justify-content-center">
      <div class="col-lg-8">
        
        <div class="card border-0 shadow-lg" style="border-radius: 24px; overflow: hidden;">
          
          <!-- Header Pattern -->
          <div class="bg-pattern py-5 text-center position-relative" style="background: linear-gradient(135deg, #a02020 0%, #212529 100%);">
            
            <div class="position-relative z-index-1">
              <span class="badge bg-white text-dark mb-3 px-3 py-2 rounded-pill" style="font-weight: 600;">
                Kategori: <?= esc($mediaLabel) ?>
              </span>
              <h2 class="text-white mb-0 fw-bold" style="font-size: 1.5rem; opacity: 0.9;">Kepribadianmu adalah:</h2>
            </div>
            
            <!-- Confetti/decorations can be added here -->
          </div>

          <!-- Body -->
          <div class="card-body text-center p-5 bg-white position-relative" style="margin-top: -30px; border-radius: 30px 30px 0 0;">
            
            <div class="icon-circle shadow-sm mb-4 mx-auto d-flex align-items-center justify-content-center" style="width: 100px; height: 100px; border-radius: 50%; background: #fff; margin-top: -60px; font-size: 2.5rem; color: #212529; border: 5px solid #fff;">
              <i class="bi <?= esc($result['icon']) ?>"></i>
            </div>

            <h1 class="display-4 fw-bold mb-4" style="color: #212529;"><?= esc($result['type_name']) ?></h1>
            
            <div class="p-4 rounded-4 mb-5" style="background: #f8f9fa; border: 1px solid #eee;">
              <p class="lead mb-0" style="color: #555; line-height: 1.8; font-size: 1.1rem;">
                <?= esc($result['type_description']) ?>
              </p>
            </div>

            <div class="d-flex flex-column flex-md-row justify-content-center gap-3">
              <a href="<?= base_url('/test') ?>" class="btn btn-outline-primary py-3 px-4 rounded-pill fw-semibold" style="border-color: #a02020; color: #a02020;">
                <i class="bi bi-arrow-repeat me-1"></i> Coba Tes Lain
              </a>
              <a href="<?= base_url('/history') ?>" class="btn py-3 px-4 rounded-pill fw-semibold text-white" style="background: linear-gradient(135deg, #a02020 0%, #212529 100%); border: none;">
                <i class="bi bi-clock-history me-1"></i> Riwayat Tes Saya
              </a>
            </div>

          </div>
        </div>

      </div>
    </div>

  </div>
</section>

<?= $this->endSection() ?>


