<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title><?= esc($title ?? 'Admin - MoodGenre') ?></title>

  <!-- Favicons -->
  <link href="<?= base_url('assets/img/icon.png') ?>" rel="icon">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <!-- Bootstrap CSS -->
  <link href="<?= base_url('assets/vendor/bootstrap/css/bootstrap.min.css') ?>" rel="stylesheet">
  <link href="<?= base_url('assets/vendor/bootstrap-icons/bootstrap-icons.css') ?>" rel="stylesheet">

  <style>
    * { box-sizing: border-box; }
    body {
      font-family: 'Poppins', sans-serif;
      background: #f0f2f5;
      min-height: 100vh;
    }

    /* Sidebar */
    .admin-sidebar {
      width: 260px;
      background: linear-gradient(180deg, #800000 0%, #4a0000 100%);
      min-height: 100vh;
      position: fixed;
      top: 0;
      left: 0;
      z-index: 100;
      transition: transform 0.3s;
      padding-top: 0;
    }
    .admin-sidebar .sidebar-brand {
      padding: 24px 20px;
      border-bottom: 1px solid rgba(255,255,255,0.1);
    }
    .admin-sidebar .sidebar-brand h3 {
      color: #fff;
      font-weight: 700;
      font-size: 1.3rem;
      margin: 0;
    }
    .admin-sidebar .sidebar-brand small {
      color: rgba(255,255,255,0.5);
      font-size: 0.75rem;
    }
    .sidebar-menu {
      list-style: none;
      padding: 16px 0;
      margin: 0;
    }
    .sidebar-menu .menu-header {
      padding: 12px 24px 6px;
      font-size: 0.7rem;
      text-transform: uppercase;
      letter-spacing: 1.5px;
      color: rgba(255,255,255,0.35);
      font-weight: 600;
    }
    .sidebar-menu li a {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 12px 24px;
      color: rgba(255,255,255,0.7);
      text-decoration: none;
      font-size: 0.9rem;
      font-weight: 400;
      transition: all 0.2s;
      border-left: 3px solid transparent;
    }
    .sidebar-menu li a:hover,
    .sidebar-menu li a.active {
      background: rgba(255,255,255,0.08);
      color: #fff;
      border-left-color: #a02020;
    }
    .sidebar-menu li a i {
      font-size: 1.15rem;
      width: 24px;
      text-align: center;
    }

    /* Main Content */
    .admin-main {
      margin-left: 260px;
      min-height: 100vh;
    }

    /* Topbar */
    .admin-topbar {
      background: #fff;
      padding: 16px 30px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.05);
      display: flex;
      align-items: center;
      justify-content: space-between;
      position: sticky;
      top: 0;
      z-index: 99;
    }
    .admin-topbar h4 {
      margin: 0;
      font-size: 1.1rem;
      font-weight: 600;
      color: #333;
    }

    /* Content */
    .admin-content {
      padding: 30px;
    }

    /* Cards */
    .stat-card {
      background: #fff;
      border-radius: 16px;
      padding: 24px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.05);
      transition: transform 0.2s;
    }
    .stat-card:hover {
      transform: translateY(-3px);
    }
    .stat-card .stat-icon {
      width: 52px;
      height: 52px;
      border-radius: 14px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.4rem;
    }
    .stat-card .stat-number {
      font-size: 1.8rem;
      font-weight: 700;
      color: #333;
    }
    .stat-card .stat-label {
      font-size: 0.8rem;
      color: #999;
      font-weight: 500;
    }

    /* Table */
    .admin-table {
      background: #fff;
      border-radius: 16px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.05);
      overflow: hidden;
    }
    .admin-table .table-header {
      padding: 20px 24px;
      border-bottom: 1px solid #f0f0f0;
      display: flex;
      align-items: center;
      justify-content: space-between;
    }
    .admin-table .table-header h5 {
      margin: 0;
      font-weight: 600;
      font-size: 1rem;
    }
    .admin-table table {
      margin: 0;
    }
    .admin-table th {
      background: #f8f9fa;
      font-weight: 600;
      font-size: 0.8rem;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      color: #666;
      border: none;
      padding: 14px 20px;
    }
    .admin-table td {
      padding: 14px 20px;
      vertical-align: middle;
      font-size: 0.88rem;
      border-color: #f5f5f5;
    }

    .btn-sm {
      border-radius: 8px;
      font-size: 0.78rem;
      padding: 5px 12px;
    }

    .alert {
      border-radius: 12px;
    }

    .badge {
      border-radius: 8px;
      padding: 5px 10px;
      font-weight: 500;
      font-size: 0.75rem;
    }

    /* Mobile */
    @media (max-width: 768px) {
      .admin-sidebar {
        transform: translateX(-100%);
      }
      .admin-sidebar.show {
        transform: translateX(0);
      }
      .admin-main {
        margin-left: 0;
      }
    }
  </style>
</head>

<body>

  <!-- Sidebar -->
  <aside class="admin-sidebar" id="adminSidebar">
    <div class="sidebar-brand">
      <h3>
        <img src="<?= base_url('assets/img/icon.png') ?>" alt="icon-MoodGenre" style="width: 35px; margin-top: -8px;">
        MoodGenre
      </h3>
      <small>Admin Panel</small>
    </div>

    <ul class="sidebar-menu">
      <li class="menu-header">Menu Utama</li>
      <li>
        <a href="<?= base_url('/admin') ?>" class="<?= uri_string() === 'admin' ? 'active' : '' ?>">
          <i class="bi bi-speedometer2"></i> Dashboard
        </a>
      </li>

      <li class="menu-header">Kelola Data</li>
      <li>
        <a href="<?= base_url('/admin/questions') ?>" class="<?= str_starts_with(uri_string(), 'admin/questions') ? 'active' : '' ?>">
          <i class="bi bi-question-circle"></i> Pertanyaan
        </a>
      </li>
      <li>
        <a href="<?= base_url('/admin/personality-types') ?>" class="<?= str_starts_with(uri_string(), 'admin/personality-types') ? 'active' : '' ?>">
          <i class="bi bi-people"></i> Tipe Kepribadian
        </a>
      </li>
      <li>
        <a href="<?= base_url('/admin/results') ?>" class="<?= str_starts_with(uri_string(), 'admin/results') ? 'active' : '' ?>">
          <i class="bi bi-clipboard-data"></i> Hasil Tes
        </a>
      </li>
      <li>
        <a href="<?= base_url('/admin/users') ?>" class="<?= str_starts_with(uri_string(), 'admin/users') ? 'active' : '' ?>">
          <i class="bi bi-person-lines-fill"></i> Pengguna
        </a>
      </li>

      <li class="menu-header">Lainnya</li>
      <li>
        <a href="<?= base_url('/') ?>">
          <i class="bi bi-house"></i> Ke Website
        </a>
      </li>
      <li>
        <a href="<?= base_url('/logout') ?>">
          <i class="bi bi-box-arrow-left"></i> Logout
        </a>
      </li>
    </ul>
  </aside>

  <!-- Main -->
  <div class="admin-main">
    <!-- Topbar -->
    <div class="admin-topbar">
      <div class="d-flex align-items-center gap-3">
        <button class="btn btn-sm btn-outline-secondary d-md-none" onclick="document.getElementById('adminSidebar').classList.toggle('show')">
          <i class="bi bi-list"></i>
        </button>
        <h4><?= esc($title ?? 'Admin') ?></h4>
      </div>
      <div class="d-flex align-items-center gap-2">
        <span class="text-muted small"><i class="bi bi-person-circle me-1"></i><?= esc(session()->get('userName')) ?></span>
      </div>
    </div>

    <!-- Content -->
    <div class="admin-content">
      <!-- Flash Messages -->
      <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
          <i class="bi bi-check-circle me-2"></i><?= session()->getFlashdata('success') ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      <?php endif; ?>
      <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
          <i class="bi bi-exclamation-circle me-2"></i><?= session()->getFlashdata('error') ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      <?php endif; ?>
      <?php if (session()->getFlashdata('errors')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
          <ul class="mb-0">
            <?php foreach (session()->getFlashdata('errors') as $err): ?>
              <li><?= esc($err) ?></li>
            <?php endforeach; ?>
          </ul>
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      <?php endif; ?>

      <?= $this->renderSection('content') ?>
    </div>
  </div>

  <script src="<?= base_url('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
  <?= $this->renderSection('scripts') ?>

</body>
</html>

