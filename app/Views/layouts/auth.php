<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title><?= esc($title ?? 'Login - MoodGenre') ?></title>

  <!-- Favicons -->
  <link href="<?= base_url('assets/img/icon.png') ?>" rel="icon">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

  <!-- Bootstrap CSS -->
  <link href="<?= base_url('assets/vendor/bootstrap/css/bootstrap.min.css') ?>" rel="stylesheet">
  <link href="<?= base_url('assets/vendor/bootstrap-icons/bootstrap-icons.css') ?>" rel="stylesheet">

  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body {
      font-family: 'Poppins', sans-serif;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      background: linear-gradient(135deg, #a02020 0%, #212529 100%);
      padding: 20px;
    }
    .auth-card {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(20px);
      border-radius: 20px;
      box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
      overflow: hidden;
      max-width: 450px;
      width: 100%;
      padding: 40px;
    }
    .auth-card .logo-area {
      text-align: center;
      margin-bottom: 30px;
    }
    .auth-card .logo-area h2 {
      font-weight: 700;
      color: #333;
      font-size: 1.8rem;
    }
    .auth-card .logo-area p {
      color: #888;
      font-size: 0.9rem;
    }
    .form-floating > .form-control {
      border-radius: 12px;
      border: 2px solid #e8e8e8;
      padding: 16px;
      height: 56px;
      transition: border-color 0.3s;
    }
    .form-floating > .form-control:focus {
      border-color: #a02020;
      box-shadow: 0 0 0 0.15rem rgba(160, 32, 32, 0.2);
    }
    .btn-auth {
      background: linear-gradient(135deg, #a02020 0%, #212529 100%);
      border: none;
      border-radius: 12px;
      padding: 14px;
      font-weight: 600;
      font-size: 1rem;
      color: #fff;
      width: 100%;
      transition: transform 0.2s, box-shadow 0.2s;
    }
    .btn-auth:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 25px rgba(160, 32, 32, 0.4);
      color: #fff;
    }
    .auth-link {
      color: #a02020;
      text-decoration: none;
      font-weight: 500;
    }
    .auth-link:hover {
      color: #212529;
      text-decoration: underline;
    }
    .alert {
      border-radius: 12px;
      font-size: 0.85rem;
    }
  </style>
</head>

<body>
  <?= $this->renderSection('content') ?>

  <script src="<?= base_url('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
</body>
</html>


