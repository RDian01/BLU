<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title><?= esc($title ?? 'Dashboard') ?> - Aplikasi BLU</title>

  <!-- General CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

  <!-- Stisla Template CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/stisla/stisla/assets/css/style.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/stisla/stisla/assets/css/components.css">
</head>
<body>
  <div id="app">
    <div class="main-wrapper">

      <!-- Navbar -->
      <div class="navbar-bg"></div>
      <nav class="navbar navbar-expand-lg main-navbar">
        <a href="<?= base_url('dashboard') ?>" class="navbar-brand sidebar-gone-hide">BLU</a>
        <ul class="navbar-nav navbar-right ml-auto">
          <li class="nav-item dropdown">
            <a href="#" class="nav-link nav-link-lg nav-link-user">
              <img alt="image" src="https://ui-avatars.com/api/?name=<?= session()->get('username') ?>" class="rounded-circle mr-1">
              <div class="d-sm-none d-lg-inline-block">Hi, <?= session()->get('username') ?></div>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?= base_url('logout') ?>" class="btn btn-danger btn-sm ml-3">Logout</a>
          </li>
        </ul>
      </nav>

      <!-- Sidebar -->
      <div class="main-sidebar sidebar-style-2">
        <aside id="sidebar-wrapper">
          <div class="sidebar-brand">
            <a href="<?= base_url('dashboard') ?>">Aplikasi BLU</a>
          </div>
          <ul class="sidebar-menu">
            <li class="menu-header">Menu Utama</li>
            <li><a class="nav-link" href="<?= base_url('dashboard') ?>"><i class="fas fa-fire"></i> <span>Dashboard</span></a></li>
            
            <?php if (session()->get('role') === 'admin'): ?>
              <li><a class="nav-link" href="<?= base_url('users') ?>"><i class="fas fa-users"></i> <span>Kelola User</span></a></li>
            <?php endif; ?>

            <?php if (session()->get('role') === 'bendahara'): ?>
              <li><a class="nav-link" href="<?= base_url('penerimaan') ?>"><i class="fas fa-money-bill"></i> <span>Penerimaan</span></a></li>
              <li><a class="nav-link" href="<?= base_url('pengeluaran') ?>"><i class="fas fa-credit-card"></i> <span>Pengeluaran</span></a></li>
            <?php endif; ?>

            <?php if (session()->get('role') === 'user'): ?>
              <li><a class="nav-link" href="<?= base_url('laporan') ?>"><i class="fas fa-file-alt"></i> <span>Laporan</span></a></li>
            <?php endif; ?>
          </ul>
        </aside>
      </div>

      <!-- Content -->
      <div class="main-content">
        <section class="section">
          <?= $this->renderSection('content') ?>
        </section>
      </div>

      <!-- Footer -->
      <footer class="main-footer">
        <div class="footer-left">
          &copy; <?= date('Y') ?> Aplikasi BLU
        </div>
        <div class="footer-right">
          v1.0
        </div>
      </footer>

    </div>
  </div>

  <!-- General JS -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

  <!-- Stisla JS -->
  <script src="https://cdn.jsdelivr.net/gh/stisla/stisla/assets/js/stisla.js"></script>
  <script src="https://cdn.jsdelivr.net/gh/stisla/stisla/assets/js/scripts.js"></script>
  <script src="https://cdn.jsdelivr.net/gh/stisla/stisla/assets/js/custom.js"></script>
</body>
</html>
