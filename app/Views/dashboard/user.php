<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Admin - BLU</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #e9ecef;
    }
    /* Sidebar */
    .sidebar {
      width: 280px;
      height: 100vh;
      position: fixed;
      left: 0;
      top: 0;
      background: #c9a100; /* gold pekat */
      color: white;
      padding-top: 20px;
      overflow-y: auto;
      transition: all 0.3s;
    }
    .sidebar h4 {
      font-size: 18px;
      font-weight: bold;
      padding: 0 10px;
    }
    .sidebar a {
      color: #fff;
      text-decoration: none;
      display: block;
      padding: 12px 20px;
      margin: 4px 10px;
      border-radius: 6px;
      transition: 0.2s;
      cursor: pointer;
    }
    .sidebar a:hover {
      background: rgba(0, 0, 0, 0.2);
    }
    .sidebar .active {
      background: rgba(0, 0, 0, 0.35);
      font-weight: bold;
    }
    .content {
      margin-left: 290px;
      padding: 20px;
      transition: margin-left 0.3s;
    }
    /* Form Profil di sidebar */
    .profile-box {
      background: rgba(255, 255, 255, 0.95);
      color: #000;
      margin: 10px;
      padding: 15px;
      border-radius: 8px;
    }
    .profile-box h5 {
      color: #c9a100;
      font-weight: bold;
    }
    /* Tombol toggle untuk mobile */
    .toggle-btn {
      display: none;
      position: fixed;
      top: 10px;
      left: 10px;
      background: #c9a100;
      border: none;
      color: white;
      padding: 10px 12px;
      border-radius: 6px;
      z-index: 1001;
    }
    @media (max-width: 768px) {
      .sidebar {
        left: -280px;
      }
      .sidebar.active {
        left: 0;
      }
      .content {
        margin-left: 0;
      }
      .toggle-btn {
        display: block;
      }
    }
  </style>
</head>
<body>

  <!-- Toggle Button (Mobile) -->
  <button class="toggle-btn" onclick="toggleSidebar()">
    <i class="bi bi-list"></i>
  </button>

  <!-- Sidebar -->
  <div class="sidebar" id="sidebar">
    <h4 class="text-center">BLU Keuangan</h4>
    <hr class="bg-light">
    <a href="/dashboard" class="<?= (url_is('/dashboard')) ? 'active' : '' ?>"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="/penerimaan" class="<?= (url_is('/penerimaan*')) ? 'active' : '' ?>"><i class="bi bi-cash-stack"></i> Penerimaan</a>
    <a href="/pengeluaran" class="<?= (url_is('/pengeluaran*')) ? 'active' : '' ?>"><i class="bi bi-wallet2"></i> Pengeluaran</a>
    <a href="/laporan" class="<?= (url_is('/laporan*')) ? 'active' : '' ?>"><i class="bi bi-file-earmark-bar-graph"></i> Laporan</a>
    
    <!-- Profil User (klik untuk toggle) -->
    <a data-bs-toggle="collapse" href="#profileCollapse" role="button" aria-expanded="false" aria-controls="profileCollapse">
      <i class="bi bi-person-circle"></i> Profil User
    </a>
    <div class="collapse" id="profileCollapse">
      <div class="profile-box">
        <h5>Update Profil</h5>
        <form method="post" action="/user/update">
          <div class="mb-2">
            <label for="username" class="form-label">Username</label>
            <input type="text" class="form-control form-control-sm" id="username" name="username" 
                   value="<?= esc($username ?? session()->get('username')) ?>" readonly>
          </div>
          <div class="mb-2">
            <label for="fullname" class="form-label">Nama Lengkap</label>
            <input type="text" class="form-control form-control-sm" id="fullname" name="fullname" 
                   value="<?= esc($fullname ?? '') ?>">
          </div>
          <div class="mb-2">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control form-control-sm" id="email" name="email" 
                   value="<?= esc($email ?? '') ?>">
          </div>
          <div class="mb-2">
            <label for="password" class="form-label">Password Baru</label>
            <input type="password" class="form-control form-control-sm" id="password" name="password" placeholder="Kosongkan jika tidak ingin ubah">
          </div>
          <button type="submit" class="btn btn-dark btn-sm w-100"><i class="bi bi-save"></i> Simpan</button>
        </form>
      </div>
    </div>

    <hr class="bg-light">
    <a href="logout" class="text-dark fw-bold bg-light"><i class="bi bi-box-arrow-right"></i> Logout</a>
  </div>

  <!-- Content -->
  <div class="content">
    <div class="bg-white p-4 rounded shadow-sm">
      <h3>Selamat Datang di Dashboard</h3>
      <p>Gunakan menu di samping untuk navigasi.</p>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    function toggleSidebar() {
      document.getElementById("sidebar").classList.toggle("active");
    }
  </script>

</body>
</html>
