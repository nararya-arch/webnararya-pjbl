<?php
require_once 'db.php';
requireAdmin();

$users = $conn->query("SELECT id, username, email, created_at FROM users ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Users - Senja Bakehouse Admin</title>
  <link rel="stylesheet" href="admin.css">
</head>
<body>

  <?php include 'sidebar.php'; ?>

  <main class="main-content">
    <div class="topbar">
      <h1>Daftar User</h1>
    </div>

    <div class="card">
      <table>
        <thead>
          <tr>
            <th>#</th>
            <th>Username</th>
            <th>Email</th>
            <th>Tanggal Daftar</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($user = $users->fetch_assoc()): ?>
          <tr>
            <td><?= $user['id'] ?></td>
            <td><?= htmlspecialchars($user['username']) ?></td>
            <td><?= htmlspecialchars($user['email']) ?></td>
            <td><?= date('d M Y, H:i', strtotime($user['created_at'])) ?></td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </main>

</body>
</html>