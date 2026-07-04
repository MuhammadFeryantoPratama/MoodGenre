<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<section class="section bg-light" style="padding-top: 120px; min-height: 100vh;">
  <div class="container" data-aos="fade-up">

    <div class="row justify-content-center">
      <div class="col-lg-8">
        
        <div class="text-center mb-4">
          <span class="badge" style="background: linear-gradient(135deg, #a02020 0%, #212529 100%); padding: 8px 16px; border-radius: 20px; font-size: 0.9rem;">
            Tes Kategori: <?= esc($mediaLabel) ?>
          </span>
          <h2 class="mt-3 fw-bold" style="color: #212529;">Jawab Pertanyaan Berikut</h2>
          <p class="text-muted">Pilih satu jawaban yang paling mendeskripsikan dirimu untuk setiap pertanyaan.</p>
        </div>

        <div class="card border-0 shadow-sm" style="border-radius: 20px; overflow: hidden;">
          <div class="card-body p-4 p-md-5">
            
            <form action="<?= base_url('/test/submit') ?>" method="POST" id="testForm">
              <?= csrf_field() ?>
              <input type="hidden" name="media_type" value="<?= esc($mediaType) ?>">

              <?php foreach ($questions as $index => $q): ?>
                <div class="question-block mb-5 pb-4 <?= $index !== count($questions) - 1 ? 'border-bottom' : '' ?>" id="q-block-<?= $index ?>">
                  <h5 class="fw-bold mb-4" style="color: #333; line-height: 1.5;">
                    <span class="text-dark me-2"><?= $index + 1 ?>.</span> <?= esc($q['question_text']) ?>
                  </h5>

                  <div class="options-container">
                    <?php 
                      // Shuffle answers slightly for randomness, but keep it consistent for the session if possible.
                      // For simplicity, we just display them as they are from the DB.
                    ?>
                    <?php foreach ($q['answers'] as $a): ?>
                      <label class="option-card d-block mb-3 p-3 rounded" style="border: 2px solid #e8e8e8; cursor: pointer; transition: all 0.2s;">
                        <div class="form-check d-flex align-items-center">
                          <input class="form-check-input me-3 mt-0" type="radio" name="answers[<?= $q['id'] ?>]" value="<?= $a['id'] ?>" required style="transform: scale(1.2);">
                          <span class="form-check-label" style="font-size: 1.05rem;">
                            <?= esc($a['answer_text']) ?>
                          </span>
                        </div>
                      </label>
                    <?php endforeach; ?>
                  </div>
                </div>
              <?php endforeach; ?>

              <div class="text-center pt-3">
                <button type="submit" class="btn btn-lg btn-primary px-5 py-3" style="border-radius: 12px; background: linear-gradient(135deg, #a02020 0%, #212529 100%); border: none; font-weight: 600; font-size: 1.1rem; width: 100%; max-width: 300px;">
                  <i class="bi bi-send-fill me-2"></i>Lihat Hasil
                </button>
              </div>

            </form>

          </div>
        </div>

      </div>
    </div>

  </div>
</section>

<style>
  .option-card:hover {
    background-color: #f8f9fa;
    border-color: #000 !important;
  }
  .option-card:has(input:checked) {
    background-color: #f0f0f0;
    border-color: #a02020 !important;
  }
  .option-card input:checked + span {
    font-weight: 600;
    color: #800000;
  }
</style>

<?= $this->endSection() ?>


