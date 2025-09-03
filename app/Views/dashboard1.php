<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<h2 class="mb-4"><i class="fas fa-home"></i> Dashboard Keuangan</h2>

<!-- Statistik -->
<div class="row g-3 mb-4">
  <div class="col-md-3">
    <div class="card shadow-sm border-0">
      <div class="card-body text-center">
        <i class="fas fa-arrow-down fa-2x text-success mb-2"></i>
        <h6 class="card-title">Total Penerimaan</h6>
        <h4 class="fw-bold">Rp 120.000.000</h4>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card shadow-sm border-0">
      <div class="card-body text-center">
        <i class="fas fa-arrow-up fa-2x text-danger mb-2"></i>
        <h6 class="card-title">Total Pengeluaran</h6>
        <h4 class="fw-bold">Rp 75.000.000</h4>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card shadow-sm border-0">
      <div class="card-body text-center">
        <i class="fas fa-wallet fa-2x text-primary mb-2"></i>
        <h6 class="card-title">Saldo Akhir</h6>
        <h4 class="fw-bold">Rp 45.000.000</h4>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card shadow-sm border-0">
      <div class="card-body text-center">
        <i class="fas fa-users fa-2x text-warning mb-2"></i>
        <h6 class="card-title">Transaksi</h6>
        <h4 class="fw-bold">128</h4>
      </div>
    </div>
  </div>
</div>

<!-- Grafik -->
<div class="card shadow-sm border-0">
  <div class="card-body">
    <h5 class="card-title"><i class="fas fa-chart-line"></i> Grafik Penerimaan & Pengeluaran</h5>
    <canvas id="financeChart" height="100"></canvas>
  </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  const ctx = document.getElementById('financeChart');
  new Chart(ctx, {
    type: 'line',
    data: {
      labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun'],
      datasets: [
        {
          label: 'Penerimaan',
          data: [20000000, 25000000, 15000000, 30000000, 20000000, 10000000],
          borderColor: 'green',
          backgroundColor: 'rgba(0, 128, 0, 0.2)',
          fill: true,
          tension: 0.3
        },
        {
          label: 'Pengeluaran',
          data: [10000000, 15000000, 12000000, 25000000, 15000000, 8000000],
          borderColor: 'red',
          backgroundColor: 'rgba(255, 0, 0, 0.2)',
          fill: true,
          tension: 0.3
        }
      ]
    },
    options: {
      responsive: true,
      plugins: {
        legend: {
          position: 'top'
        }
      },
      scales: {
        y: {
          ticks: {
            callback: function(value) {
              return 'Rp ' + value.toLocaleString();
            }
          }
        }
      }
    }
  });
</script>

<?= $this->endSection() ?>

