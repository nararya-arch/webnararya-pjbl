<?php
require_once 'db.php';
requireAdmin();

// Total pemasukan
$revenueResult = $conn->query("SELECT SUM(total) as total_revenue FROM orders");
$revenue = $revenueResult->fetch_assoc()['total_revenue'] ?? 0;

// Total pesanan
$orderResult = $conn->query("SELECT COUNT(*) as total_orders FROM orders");
$totalOrders = $orderResult->fetch_assoc()['total_orders'] ?? 0;

// Pesanan pending
$pendingResult = $conn->query("SELECT COUNT(*) as pending FROM orders WHERE status = 'pending'");
$pending = $pendingResult->fetch_assoc()['pending'] ?? 0;

// Total user
$userResult = $conn->query("SELECT COUNT(*) as total_users FROM users");
$totalUsers = $userResult->fetch_assoc()['total_users'] ?? 0;

// Pesanan terbaru
$recentOrders = $conn->query("SELECT * FROM orders ORDER BY created_at DESC LIMIT 5");

// Pemasukan per hari (7 hari terakhir)
$chartData = $conn->query("
    SELECT DATE(created_at) as tanggal, SUM(total) as total
    FROM orders
    WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
    GROUP BY DATE(created_at)
    ORDER BY tanggal ASC
");
$chartLabels = [];
$chartValues = [];
while ($row = $chartData->fetch_assoc()) {
    $chartLabels[] = $row['tanggal'];
    $chartValues[] = $row['total'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard - Senja Bakehouse Admin</title>
  <link rel="stylesheet" href="admin.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

  <?php include 'sidebar.php'; ?>

  <main class="main-content">
    <div class="topbar">
      <h1>Dashboard</h1>
      <span>Halo, <strong><?= htmlspecialchars($_SESSION['admin']) ?></strong> 👋</span>
    </div>

    <!-- STAT CARDS -->
    <div class="stat-grid">
      <div class="stat-card">
        <div class="stat-icon">💰</div>
        <div>
          <div class="stat-label">Total Pemasukan</div>
          <div class="stat-value">Rp<?= number_format($revenue, 0, ',', '.') ?></div>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-icon">🛒</div>
        <div>
          <div class="stat-label">Total Pesanan</div>
          <div class="stat-value"><?= $totalOrders ?></div>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-icon">⏳</div>
        <div>
          <div class="stat-label">Pesanan Pending</div>
          <div class="stat-value"><?= $pending ?></div>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-icon">👥</div>
        <div>
          <div class="stat-label">Total User</div>
          <div class="stat-value"><?= $totalUsers ?></div>
        </div>
      </div>
    </div>

    <!-- CHART -->
    <div class="card">
      <h2>Pemasukan 7 Hari Terakhir</h2>
      <canvas id="revenueChart" height="100"></canvas>
    </div>

    <!-- PESANAN TERBARU -->
    <div class="card">
      <div class="card-header">
        <h2>Pesanan Terbaru</h2>
        <a href="orders.php" class="btn-link">Lihat semua →</a>
      </div>
      <table>
        <thead>
          <tr>
            <th>#</th>
            <th>Total</th>
            <th>Catatan</th>
            <th>Status</th>
            <th>Tanggal</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($order = $recentOrders->fetch_assoc()): ?>
          <tr>
            <td><?= $order['id'] ?></td>
            <td>Rp<?= number_format($order['total'], 0, ',', '.') ?></td>
            <td><?= htmlspecialchars($order['note'] ?? '-') ?></td>
            <td><span class="badge badge-<?= $order['status'] ?>"><?= $order['status'] ?></span></td>
            <td><?= date('d M Y, H:i', strtotime($order['created_at'])) ?></td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </main>

<script>
    const ctx = document.getElementById('revenueChart').getContext('2d');
    new Chart(ctx, {
      type: 'line',
      data: {
        labels: <?= json_encode($chartLabels) ?>,
        datasets: [{
          label: 'Pemasukan (Rp)',
          data: <?= json_encode($chartValues) ?>,
          borderColor: '#c47a3c',
          backgroundColor: 'rgba(196, 122, 60, 0.1)',
          borderWidth: 2,
          fill: true,
          tension: 0.4,
          pointBackgroundColor: '#c47a3c',
          pointRadius: 5
        }]
      },
      options: {
        responsive: true,
        plugins: {
          legend: { display: false }
        },
        scales: {
          y: {
            beginAtZero: true,
            ticks: {
              callback: v => 'Rp' + v.toLocaleString('id-ID')
            }
          }
        }
      }
    });
  </script>

</body>
</html>