<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<?php
$actionUrl = $isEdit ? base_url('admin/users/update/' . $user['id']) : base_url('admin/users/store');
?>

<div class="card border-0 shadow-sm">
  <div class="card-header bg-white py-3">
    <h5 class="mb-0">
      <i class="bi <?= $isEdit ? 'bi-pencil-square' : 'bi-person-plus-fill' ?> me-2"></i>
      <?= $isEdit ? 'Edit Pengguna' : 'Tambah Pengguna Baru' ?>
    </h5>
  </div>
  <div class="card-body p-4">
    <form action="<?= $actionUrl ?>" method="POST">
      <?= csrf_field() ?>

      <?php if (session()->has('errors')): ?>
        <div class="alert alert-danger mb-4">
          <ul class="mb-0">
            <?php foreach (session('errors') as $error): ?>
              <li><?= esc($error) ?></li>
            <?php endforeach ?>
          </ul>
        </div>
      <?php endif ?>

      <div class="row">
        <div class="col-md-6 mb-3">
          <label for="name" class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
          <input type="text" class="form-control" id="name" name="name" 
                 value="<?= old('name', $user['name'] ?? '') ?>" required>
        </div>
        
        <div class="col-md-6 mb-3">
          <label for="email" class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
          <input type="email" class="form-control" id="email" name="email" 
                 value="<?= old('email', $user['email'] ?? '') ?>" required>
        </div>
      </div>

      <div class="row">
        <div class="col-md-6 mb-3">
          <label for="password" class="form-label fw-semibold">
            Password <?= !$isEdit ? '<span class="text-danger">*</span>' : '' ?>
          </label>
          <input type="password" class="form-control" id="password" name="password" <?= !$isEdit ? 'required' : '' ?>>
          <?php if ($isEdit): ?>
            <div class="form-text text-muted small">
              <i class="bi bi-info-circle me-1"></i>Kosongkan jika tidak ingin mengubah password.
            </div>
          <?php endif; ?>
        </div>

        <div class="col-md-6 mb-3">
          <label for="role" class="form-label fw-semibold">Role <span class="text-danger">*</span></label>
          <select class="form-select" id="role" name="role" required>
            <option value="user" <?= old('role', $user['role'] ?? '') === 'user' ? 'selected' : '' ?>>User</option>
            <option value="admin" <?= old('role', $user['role'] ?? '') === 'admin' ? 'selected' : '' ?>>Admin</option>
          </select>
        </div>
      </div>

      <div class="d-flex justify-content-end mt-4">
        <a href="<?= base_url('admin/users') ?>" class="btn btn-light me-2">Batal</a>
        <button type="submit" class="btn btn-primary" style="background: #800000; border: none;">
          <i class="bi bi-save me-1"></i> Simpan Data
        </button>
      </div>
    </form>
  </div>
</div>

<?= $this->endSection() ?>
