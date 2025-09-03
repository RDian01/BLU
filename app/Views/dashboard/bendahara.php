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
      background-color: #f8f9fa;
    }
    .sidebar {
      width: 250px;
      height: 100vh;
      position: fixed;
      left: 0;
      top: 0;
      background: #000;
      color: white;
      padding-top: 20px;
    }
    .sidebar a {
      color: #ddd;
      text-decoration: none;
      display: block;
      padding: 12px 20px;
      margin: 4px 0;
      border-radius: 6px;
    }
    .sidebar a:hover {
      background: rgba(255, 255, 255, 0.15);
    }
    .sidebar .active {
      background: rgba(255, 255, 255, 0.3);
      font-weight: bold;
    }
    .content {
      margin-left: 260px;
      padding: 20px;
    }
    .user-card {
      background: #e7f1ff;
      padding: 20px;
      border-radius: 10px;
    }
  </style>
</head>
<body>

  <!-- Sidebar -->
  <div class="sidebar">
    <h4 class="text-center">BLU Keuangan</h4>
    <hr class="bg-light">
    <a href="#"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="#"><i class="bi bi-cash-stack"></i> Penerimaan</a>
    <a href="#"><i class="bi bi-wallet2"></i> Pengeluaran</a>
    <a href="#"><i class="bi bi-file-earmark-bar-graph"></i> Laporan</a>
    <hr class="bg-light">
    <a href="logout" class="text-danger"><i class="bi bi-box-arrow-right"></i> Logout</a>
  </div>

  <!-- Content -->
  <div class="content">
    <h2>Dashboard Admin</h2>
    <div class="user-card mt-3">
      <h4>Halo, <?= esc($username ?? session()->get('username')) ?></h4>
      <p>Anda login sebagai <b>Bendahara</b>. Berikut ringkasan aktivitas hari ini.</p>
    </div>

    <!-- contoh isi dashboard -->
    <div class="row mt-4">
      <div class="col-md-4">
        <div class="card shadow-sm">
          <div class="card-body text-center">
            <i class="bi bi-cash-stack fs-1 text-success"></i>
            <h5 class="mt-2">Total Penerimaan</h5>
            <p class="fw-bold">Rp 12.500.000</p>
          </div>
        </div>
      </div>
      
      <div class="col-md-4">
        <div class="card shadow-sm">
          <div class="card-body text-center">
            <i class="bi bi-wallet2 fs-1 text-danger"></i>
            <h5 class="mt-2">Total Pengeluaran</h5>
            <p class="fw-bold">Rp 8.250.000</p>
          </div>
        </div>
      </div>
      
      <div class="col-md-4">
        <div class="card shadow-sm">
          <div class="card-body text-center">
            <i class="bi bi-graph-up-arrow fs-1 text-primary"></i>
            <h5 class="mt-2">Saldo Akhir</h5>
            <p class="fw-bold">Rp 4.250.000</p>
          </div>
        </div>
      </div>
    </div>
  </div>

</body>
</html>
