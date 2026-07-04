<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="admin-table">
  <div class="table-header">
    <h5><i class="bi bi-question-circle me-2"></i>Daftar Pertanyaan</h5>
    <a href="<?= base_url('admin/questions/create') ?>" class="btn btn-sm btn-primary" style="background: #800000; border: none;">
      <i class="bi bi-plus-lg me-1"></i> Tambah
    </a>
  </div>
  <div class="table-responsive">
    <table class="table table-hover align-middle">
      <thead>
        <tr>
          <th width="5%">No</th>
          <th width="15%">Kategori</th>
          <th width="60%">Pertanyaan</th>
          <th width="20%" class="text-end">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($questions)): ?>
          <tr>
            <td colspan="4" class="text-center py-4 text-muted">Belum ada pertanyaan.</td>
          </tr>
        <?php else: ?>
          <?php foreach ($questions as $index => $q): ?>
            <tr>
              <td><?= $index + 1 ?></td>
              <td>
                <?php 
                  $badgeColor = $q['media_type'] === 'anime' ? 'bg-info' : ($q['media_type'] === 'film' ? 'bg-danger' : 'bg-warning text-dark');
                ?>
                <span class="badge <?= $badgeColor ?> text-capitalize"><?= esc($q['media_type']) ?></span>
              </td>
              <td><?= esc($q['question_text']) ?></td>
              <td class="text-end">
                <a href="<?= base_url('admin/questions/edit/' . $q['id']) ?>" class="btn btn-sm btn-outline-primary">
                  <i class="bi bi-pencil"></i>
                </a>
                <a href="<?= base_url('admin/questions/delete/' . $q['id']) ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Yakin ingin menghapus pertanyaan ini?');">
                  <i class="bi bi-trash"></i>
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?= $this->endSection() ?>

