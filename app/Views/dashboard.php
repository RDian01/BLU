<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard BLU Kampus</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-gray-100 text-gray-800">
  <!-- Header + Logout -->
  <div class="flex justify-between items-center bg-white shadow p-4 mb-6">
    <h1 class="text-xl font-bold">Dashboard Keuangan BLU Politeknik STTT Bandung</h1>
    <a href="logout" 
       class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded">
       Logout
    </a>
  </div>

  <div class="p-6">
    <!-- KPI Cards -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
      <div class="bg-white p-4 rounded shadow">
        <p class="text-gray-500 text-sm">Saldo Kas</p>
        <h2 class="text-xl font-bold">Rp 1.2 M</h2>
      </div>
      <div class="bg-white p-4 rounded shadow">
        <p class="text-gray-500 text-sm">Penerimaan Hari Ini</p>
        <h2 class="text-xl font-bold">Rp 45 Jt</h2>
      </div>
      <div class="bg-white p-4 rounded shadow">
        <p class="text-gray-500 text-sm">Pengeluaran Hari Ini</p>
        <h2 class="text-xl font-bold">Rp 32 Jt</h2>
      </div>
      <div class="bg-white p-4 rounded shadow">
        <p class="text-gray-500 text-sm">Outstanding VA</p>
        <h2 class="text-xl font-bold">Rp 80 Jt</h2>
      </div>
    </div>

    <!-- Charts -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
      <div class="bg-white p-4 rounded shadow">
        <h3 class="font-semibold mb-2">Arus Kas Bulanan</h3>
        <canvas id="cashflowChart" height="120"></canvas>
      </div>
      <div class="bg-white p-4 rounded shadow">
        <h3 class="font-semibold mb-2">Realisasi vs RBA</h3>
        <canvas id="realisasiChart" height="120"></canvas>
      </div>
    </div>

    <!-- Transactions -->
    <div class="bg-white p-4 rounded shadow">
      <h3 class="font-semibold mb-2">Transaksi Terbaru</h3>
      <table class="w-full text-left border">
        <thead class="bg-gray-200">
          <tr>
            <th class="p-2">Tanggal</th>
            <th class="p-2">Deskripsi</th>
            <th class="p-2">Jenis</th>
            <th class="p-2">Jumlah</th>
          </tr>
        </thead>
        <tbody>
          <tr class="border-t">
            <td class="p-2">24/08/2025</td>
            <td class="p-2">Penerimaan Mahasiswa</td>
            <td class="p-2 text-green-600">Masuk</td>
            <td class="p-2">Rp 15 Jt</td>
          </tr>
          <tr class="border-t">
            <td class="p-2">23/08/2025</td>
            <td class="p-2">Pembelian ATK</td>
            <td class="p-2 text-red-600">Keluar</td>
            <td class="p-2">Rp 2 Jt</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>

  <script>
    // Arus Kas Bulanan - 3 bulan terakhir
    new Chart(document.getElementById('cashflowChart'), {
      type: 'bar',
      data: {
        labels: ['Juni', 'Juli', 'Agustus'],
        datasets: [
          { label: 'Penerimaan', data: [200, 250, 300], backgroundColor: 'rgba(34,197,94,0.7)' },
          { label: 'Pengeluaran', data: [150, 180, 220], backgroundColor: 'rgba(239,68,68,0.7)' }
        ]
      }
    });

    // Realisasi vs RBA
    new Chart(document.getElementById('realisasiChart'), {
      type: 'doughnut',
      data: {
        labels: ['Realisasi', 'Sisa RBA'],
        datasets: [{ data: [70, 30], backgroundColor: ['#3b82f6','#e5e7eb'] }]
      }
    });
  </script>
</body>
</html>
