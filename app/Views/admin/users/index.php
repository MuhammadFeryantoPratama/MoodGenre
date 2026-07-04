<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="admin-table">
  <div class="table-header d-flex justify-content-between align-items-center">
    <h5 class="mb-0"><i class="bi bi-person-lines-fill me-2"></i>Daftar Pengguna</h5>
    <a href="<?= base_url('admin/users/create') ?>" class="btn btn-sm btn-primary" style="background: #800000; border: none;">
      <i class="bi bi-plus-lg me-1"></i> Tambah Pengguna
    </a>
  </div>
  <div class="table-responsive">
    <table class="table table-hover align-middle">
      <thead>
        <tr>
          <th>Nama Lengkap</th>
          <th>Email</th>
          <th>Role</th>
          <th>Tanggal Bergabung</th>
          <th class="text-center">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($users)): ?>
          <tr>
            <td colspan="5" class="text-center py-4 text-muted">Belum ada pengguna.</td>
          </tr>
        <?php else: ?>
          <?php foreach ($users as $u): ?>
            <tr>
              <td>
                <div class="d-flex align-items-center">
                  <div class="bg-light rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                    <i class="bi bi-person-fill text-secondary fs-5"></i>
                  </div>
                  <span class="fw-semibold text-dark"><?= esc($u['name']) ?></span>
                </div>
              </td>
              <td><a href="mailto:<?= esc($u['email']) ?>" class="text-decoration-none"><?= esc($u['email']) ?></a></td>
              <td>
                <?php if ($u['role'] === 'admin'): ?>
                  <span class="badge bg-danger">Admin</span>
                <?php else: ?>
                  <span class="badge bg-info">User</span>
                <?php endif; ?>
              </td>
              <td><?= date('d M Y H:i', strtotime($u['created_at'])) ?></td>
              <td class="text-center">
                <a href="<?= base_url('admin/users/show/' . $u['id']) ?>" class="btn btn-sm btn-outline-info" title="Detail">
                  <i class="bi bi-eye"></i>
                </a>
                <a href="<?= base_url('admin/users/edit/' . $u['id']) ?>" class="btn btn-sm btn-outline-primary" title="Edit">
                  <i class="bi bi-pencil"></i>
                </a>
                <?php if ($u['id'] != session()->get('userId')): ?>
                  <a href="<?= base_url('admin/users/delete/' . $u['id']) ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Yakin ingin menghapus pengguna ini?')" title="Hapus">
                    <i class="bi bi-trash"></i>
                  </a>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?= $this->endSection() ?>
