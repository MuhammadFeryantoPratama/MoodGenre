<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<?php 
$isEdit = isset($question);
$actionUrl = $isEdit ? base_url('admin/questions/update/' . $question['id']) : base_url('admin/questions/store');
?>

<div class="card border-0 shadow-sm" style="border-radius: 16px;">
  <div class="card-header bg-white p-4 border-bottom">
    <h5 class="mb-0 fw-bold"><?= $isEdit ? 'Edit Pertanyaan' : 'Tambah Pertanyaan' ?></h5>
  </div>
  <div class="card-body p-4">
    
    <form action="<?= $actionUrl ?>" method="POST">
      <?= csrf_field() ?>

      <div class="row mb-4">
        <div class="col-md-3">
          <label class="form-label fw-semibold">Kategori Media <span class="text-danger">*</span></label>
          <select name="media_type" class="form-select" required>
            <option value="">Pilih Kategori...</option>
            <option value="anime" <?= ($isEdit && $question['media_type'] == 'anime') || old('media_type') == 'anime' ? 'selected' : '' ?>>Anime</option>
            <option value="film" <?= ($isEdit && $question['media_type'] == 'film') || old('media_type') == 'film' ? 'selected' : '' ?>>Film</option>
            <option value="drama" <?= ($isEdit && $question['media_type'] == 'drama') || old('media_type') == 'drama' ? 'selected' : '' ?>>Drama</option>
          </select>
        </div>
        <div class="col-md-9">
          <label class="form-label fw-semibold">Teks Pertanyaan <span class="text-danger">*</span></label>
          <input type="text" name="question_text" class="form-control" value="<?= esc(old('question_text', $question['question_text'] ?? '')) ?>" required>
        </div>
      </div>

      <hr class="my-4">

      <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-bold mb-0">Pilihan Jawaban</h6>
        <button type="button" class="btn btn-sm btn-outline-primary" id="btnAddAnswer"><i class="bi bi-plus"></i> Tambah Jawaban</button>
      </div>

      <div id="answersContainer">
        <?php 
        $existingAnswers = $isEdit ? $answers : [];
        if (empty($existingAnswers)) {
            // Default 2 empty inputs
            $existingAnswers = [
                ['answer_text' => '', 'personality_type_id' => '', 'score' => 3],
                ['answer_text' => '', 'personality_type_id' => '', 'score' => 3],
            ];
        }
        ?>

        <?php foreach ($existingAnswers as $index => $ans): ?>
          <div class="row g-2 mb-3 answer-row align-items-center">
            <div class="col-md-5">
              <input type="text" name="answer_text[]" class="form-control form-control-sm" placeholder="Teks Jawaban" value="<?= esc($ans['answer_text']) ?>" required>
            </div>
            <div class="col-md-4">
              <select name="answer_personality_type_id[]" class="form-select form-select-sm" required>
                <option value="">-- Hubungkan ke Kepribadian --</option>
                <?php foreach ($personalityTypes as $pt): ?>
                  <option value="<?= $pt['id'] ?>" <?= $pt['id'] == $ans['personality_type_id'] ? 'selected' : '' ?>>
                    <?= esc($pt['type_name']) ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-2">
              <input type="number" name="answer_score[]" class="form-control form-control-sm" placeholder="Skor" value="<?= esc($ans['score'] ?? 3) ?>" min="1" required>
            </div>
            <div class="col-md-1 text-end">
              <button type="button" class="btn btn-sm btn-outline-danger btn-remove-answer"><i class="bi bi-trash"></i></button>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <div class="mt-4 text-end">
        <a href="<?= base_url('admin/questions') ?>" class="btn btn-light me-2">Batal</a>
        <button type="submit" class="btn btn-primary" style="background: #800000; border: none;">Simpan Pertanyaan</button>
      </div>

    </form>

  </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
  const container = document.getElementById('answersContainer');
  const btnAdd = document.getElementById('btnAddAnswer');

  // Handle remove answer
  container.addEventListener('click', function(e) {
    if (e.target.closest('.btn-remove-answer')) {
      const rows = container.querySelectorAll('.answer-row');
      if (rows.length > 2) {
        e.target.closest('.answer-row').remove();
      } else {
        alert('Minimal harus ada 2 pilihan jawaban.');
      }
    }
  });

  // Handle add answer
  btnAdd.addEventListener('click', function() {
    const firstRow = container.querySelector('.answer-row');
    const newRow = firstRow.cloneNode(true);
    
    // Clear values
    newRow.querySelector('input[type="text"]').value = '';
    newRow.querySelector('select').selectedIndex = 0;
    
    container.appendChild(newRow);
  });
});
</script>
<?= $this->endSection() ?>

