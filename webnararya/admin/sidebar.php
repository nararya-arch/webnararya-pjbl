<aside class="sidebar">
  <div class="sidebar-logo">🍰 Senja Bakehouse</div>
  <nav>
    <a href="index.php" class="<?= basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : '' ?>">
      📊 Dashboard
    </a>
    <a href="orders.php" class="<?= basename($_SERVER['PHP_SELF']) == 'orders.php' ? 'active' : '' ?>">
      🛒 Pesanan
    </a>
    <a href="stock.php" class="<?= basename($_SERVER['PHP_SELF']) == 'stock.php' ? 'active' : '' ?>">
      📦 Stok
    </a>
    <a href="users.php" class="<?= basename($_SERVER['PHP_SELF']) == 'users.php' ? 'active' : '' ?>">
      👥 Users
    </a>
    <a href="logout.php" class="logout">🚪 Logout</a>
  </nav>
</aside>