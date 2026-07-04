<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<?php 
$isEdit = isset($type);
$actionUrl = $isEdit ? base_url('admin/personality-types/update/' . $type['id']) : base_url('admin/personality-types/store');
?>

<div class="row justify-content-center">
  <div class="col-lg-8">
    
    <div class="card border-0 shadow-sm" style="border-radius: 16px;">
      <div class="card-header bg-white p-4 border-bottom">
        <h5 class="mb-0 fw-bold"><?= $isEdit ? 'Edit Tipe Kepribadian' : 'Tambah Tipe Kepribadian' ?></h5>
      </div>
      <div class="card-body p-4 p-md-5">
        
        <form action="<?= $actionUrl ?>" method="POST">
          <?= csrf_field() ?>

          <div class="mb-4">
            <label class="form-label fw-semibold">Nama Tipe <span class="text-danger">*</span></label>
            <input type="text" name="type_name" class="form-control" value="<?= esc(old('type_name', $type['type_name'] ?? '')) ?>" placeholder="Contoh: Petualang" required>
          </div>

          <div class="mb-4">
            <label class="form-label fw-semibold">Icon Bootstrap <span class="text-danger">*</span></label>
            <div class="input-group">
              <span class="input-group-text"><i class="bi <?= esc(old('icon', $type['icon'] ?? 'bi-star')) ?>" id="iconPreview"></i></span>
              <input type="text" name="icon" id="iconInput" class="form-control" value="<?= esc(old('icon', $type['icon'] ?? 'bi-star')) ?>" placeholder="Contoh: bi-compass" required>
            </div>
            <small class="text-muted mt-1 d-block">Gunakan class icon dari <a href="https://icons.getbootstrap.com/" target="_blank">Bootstrap Icons</a></small>
          </div>

          <div class="mb-5">
            <label class="form-label fw-semibold">Deskripsi <span class="text-danger">*</span></label>
            <textarea name="description" class="form-control" rows="5" placeholder="Penjelasan tentang tipe kepribadian ini..." required><?= esc(old('description', $type['description'] ?? '')) ?></textarea>
          </div>

          <div class="text-end">
            <a href="<?= base_url('admin/personality-types') ?>" class="btn btn-light me-2">Batal</a>
            <button type="submit" class="btn btn-primary px-4" style="background: #800000; border: none;">Simpan</button>
          </div>
        </form>

      </div>
    </div>

  </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.getElementById('iconInput').addEventListener('input', function() {
  const iconClass = this.value.trim() || 'bi-star';
  document.getElementById('iconPreview').className = 'bi ' + iconClass;
});
</script>
<?= $this->endSection() ?>

