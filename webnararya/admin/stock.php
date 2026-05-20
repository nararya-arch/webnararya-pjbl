<?php
require_once 'db.php';
requireAdmin();

// Tambah / update stok
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id       = (int)($_POST['id'] ?? 0);
    $qty      = (int)($_POST['qty'] ?? 0);
    $name     = trim($_POST['product_name'] ?? '');

    if ($id > 0) {
        // Update
        $stmt = $conn->prepare("UPDATE stock SET qty = ?, product_name = ? WHERE id = ?");
        $stmt->bind_param("isi", $qty, $name, $id);
        $stmt->execute();
    } else {
        // Tambah baru
        $stmt = $conn->prepare("INSERT INTO stock (product_name, qty) VALUES (?, ?)");
        $stmt->bind_param("si", $name, $qty);
        $stmt->execute();
    }
    header("Location: stock.php");
    exit;
}

// Hapus stok
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM stock WHERE id = $id");
    header("Location: stock.php");
    exit;
}

$stocks = $conn->query("SELECT * FROM stock ORDER BY product_name ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Stok - Senja Bakehouse Admin</title>
  <link rel="stylesheet" href="admin.css">
</head>
<body>

  <?php include 'sidebar.php'; ?>

  <main class="main-content">
    <div class="topbar">
      <h1>Manajemen Stok</h1>
    </div>

    <!-- FORM TAMBAH -->
    <div class="card">
      <h2>Tambah Menu Baru</h2>
      <form method="POST" class="stock-form">
        <input type="hidden" name="id" value="0">
        <input type="text" name="product_name" placeholder="Nama menu" required>
        <input type="number" name="qty" placeholder="Jumlah stok" min="0" required>
        <button type="submit" class="btn-primary">Tambah</button>
      </form>
    </div>

    <!-- TABEL STOK -->
    <div class="card">
      <table>
        <thead>
          <tr>
            <th>#</th>
            <th>Nama Menu</th>
            <th>Stok</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($stock = $stocks->fetch_assoc()): ?>
          <tr>
            <td><?= $stock['id'] ?></td>
            <td><?= htmlspecialchars($stock['product_name']) ?></td>
            <td><?= $stock['qty'] ?></td>
            <td>
              <?php if ($stock['qty'] <= 0): ?>
                <span class="badge badge-dibatalkan">Habis</span>
              <?php elseif ($stock['qty'] <= 3): ?>
                <span class="badge badge-pending">Menipis</span>
              <?php else: ?>
                <span class="badge badge-selesai">Tersedia</span>
              <?php endif; ?>
            </td>
            <td class="action-btns">
              <button class="btn-edit" onclick="editStock(<?= $stock['id'] ?>, '<?= htmlspecialchars($stock['product_name'], ENT_QUOTES) ?>', <?= $stock['qty'] ?>)">Edit</button>
              <a href="?delete=<?= $stock['id'] ?>" class="btn-delete" onclick="return confirm('Hapus menu ini?')">Hapus</a>
            </td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>

    <!-- MODAL EDIT -->