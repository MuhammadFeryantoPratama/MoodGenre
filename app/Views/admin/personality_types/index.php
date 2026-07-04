<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="admin-table">
  <div class="table-header">
    <h5><i class="bi bi-people me-2"></i>Daftar Tipe Kepribadian</h5>
    <a href="<?= base_url('admin/personality-types/create') ?>" class="btn btn-sm btn-primary" style="background: #800000; border: none;">
      <i class="bi bi-plus-lg me-1"></i> Tambah
    </a>
  </div>
  <div class="table-responsive">
    <table class="table table-hover align-middle">
      <thead>
        <tr>
          <th width="10%">Icon</th>
          <th width="20%">Nama Tipe</th>
          <th width="50%">Deskripsi</th>
          <th width="20%" class="text-end">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($types)): ?>
          <tr>
            <td colspan="4" class="text-center py-4 text-muted">Belum ada tipe kepribadian.</td>
          </tr>
        <?php else: ?>
          <?php foreach ($types as $t): ?>
            <tr>
              <td class="text-center">
                <i class="bi <?= esc($t['icon']) ?> fs-4" style="color: #212529;"></i>
              </td>
              <td><strong><?= esc($t['type_name']) ?></strong></td>
              <td><span class="d-inline-block text-truncate" style="max-width: 350px;"><?= esc($t['description']) ?></span></td>
              <td class="text-end">
                <a href="<?= base_url('admin/personality-types/edit/' . $t['id']) ?>" class="btn btn-sm btn-outline-primary">
                  <i class="bi bi-pencil"></i>
                </a>
                <a href="<?= base_url('admin/personality-types/delete/' . $t['id']) ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Yakin ingin menghapus? Menghapus tipe kepribadian akan menghapus jawaban dan hasil yang terkait.');">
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


