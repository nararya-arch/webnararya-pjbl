<?php
require_once 'db.php';
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id'])) {
    $id = (int) $_POST['order_id'];

    if (isset($_POST['status'])) {
        $status = $_POST['status'];
        $allowedStatus = ['pending', 'selesai', 'dibatalkan'];
        if (in_array($status, $allowedStatus)) {
            $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
            $stmt->bind_param("si", $status, $id);
            $stmt->execute();
        }
    }

    if (isset($_POST['payment_action'])) {
        $paymentAction = $_POST['payment_action'];

        if ($paymentAction === 'acc') {
            $paymentStatus = 'success';
            $orderStatus   = 'selesai';
        } elseif ($paymentAction === 'reject') {
            $paymentStatus = 'rejected';
            $orderStatus   = 'dibatalkan';
        } else {
            $paymentStatus = 'pending';
            $orderStatus   = 'pending';
        }

        $stmt = $conn->prepare("UPDATE orders SET payment_status = ?, status = ? WHERE id = ?");
        $stmt->bind_param("ssi", $paymentStatus, $orderStatus, $id);
        $stmt->execute();
    }

    header("Location: orders.php");
    exit;
}

$orders = $conn->query("SELECT * FROM orders ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pesanan - Senja Bakehouse Admin</title>
  <link rel="stylesheet" href="admin.css">
</head>
<body>

  <?php include 'sidebar.php'; ?>

  <main class="main-content">
    <div class="topbar">
      <h1>Kelola Pesanan</h1>
    </div>

    <div class="card">
      <table>
        <thead>
          <tr>
            <th>#</th>
            <th>Customer</th>
            <th>WhatsApp</th>
            <th>Total</th>
            <th>Catatan</th>
            <th>Metode Bayar</th>
            <th>Status Bayar</th>
            <th>Status Pesanan</th>
            <th>Tanggal</th>
            <th>Detail</th>
            <th>Bukti</th>
            <th>Aksi Pesanan</th>
            <th>Aksi Pembayaran</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($orders && $orders->num_rows > 0): ?>
            <?php while ($order = $orders->fetch_assoc()): ?>
              <?php
                $items = $conn->prepare("SELECT * FROM order_items WHERE order_id = ?");
                $items->bind_param("i", $order['id']);
                $items->execute();
                $itemResult = $items->get_result();

                $paymentMethod = $order['payment_method'] ?? 'cash';
                $paymentStatus = $order['payment_status'] ?? 'pending';

                if ($paymentStatus === 'success') {
                    $paymentLabel = 'Payment Successful';
                    $paymentBadge = 'badge-payment-success';
                } elseif ($paymentStatus === 'rejected') {
                    $paymentLabel = 'Payment Rejected';
                    $paymentBadge = 'badge-payment-rejected';
                } else {
                    $paymentLabel = 'Payment Pending';
                    $paymentBadge = 'badge-payment-pending';
                }
              ?>
              <tr>
                <td><?= $order['id'] ?></td>
                <td><?= htmlspecialchars($order['username'] ?? '-') ?></td>
                <td>
                  <?php if (!empty($order['customer_whatsapp']) && $order['customer_whatsapp'] !== '-'): ?>
                    <a href="https://wa.me/<?= preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $order['customer_whatsapp'])) ?>" target="_blank" class="btn-wa">WhatsApp</a>
                  <?php else: ?>
                    -
                  <?php endif; ?>
                </td>
                <td>Rp<?= number_format($order['total'], 0, ',', '.') ?></td>
                <td><?= htmlspecialchars($order['note'] ?? '-') ?></td>
                <td><span class="badge badge-method"><?= strtoupper(htmlspecialchars($paymentMethod)) ?></span></td>
                <td><span class="badge <?= $paymentBadge ?>"><?= $paymentLabel ?></span></td>
                <td><span class="badge badge-<?= htmlspecialchars($order['status']) ?>"><?= htmlspecialchars($order['status']) ?></span></td>
                <td><?= date('d M Y, H:i', strtotime($order['created_at'])) ?></td>
                <td>
                  <ul class="item-list">
                    <?php if ($itemResult && $itemResult->num_rows > 0): ?>
                      <?php while ($item = $itemResult->fetch_assoc()): ?>
                        <li><?= htmlspecialchars($item['product_name']) ?> x<?= $item['qty'] ?></li>
                      <?php endwhile; ?>
                    <?php else: ?>
                      <li>-</li>
                    <?php endif; ?>
                  </ul>
                </td>
                <td>
                  <?php if (!empty($order['bukti_transfer'])): ?>
                    <a href="../<?= $order['bukti_transfer'] ?>" target="_blank">
                      <img src="../<?= $order['bukti_transfer'] ?>" style="width:60px;height:60px;object-fit:cover;border-radius:8px;">
                    </a>
                  <?php else: ?>
                    -
                  <?php endif; ?>
                </td>
                <td>
                  <form method="POST">
                    <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                    <select name="status" onchange="this.form.submit()">
                      <option value="pending"    <?= $order['status'] == 'pending'    ? 'selected' : '' ?>>Pending</option>
                      <option value="selesai"    <?= $order['status'] == 'selesai'    ? 'selected' : '' ?>>Selesai</option>
                      <option value="dibatalkan" <?= $order['status'] == 'dibatalkan' ? 'selected' : '' ?>>Dibatalkan</option>
                    </select>
                  </form>
                </td>
                <td>
                  <?php if ($paymentStatus === 'pending'): ?>
                    <div class="payment-actions">
                      <form method="POST">
                        <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                        <button type="submit" name="payment_action" value="acc" class="btn-acc">ACC</button>
                      </form>
                      <form method="POST">
                        <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                        <button type="submit" name="payment_action" value="reject" class="btn-reject">Tolak</button>
                      </form>
                    </div>
                  <?php elseif ($paymentStatus === 'success'): ?>
                    <span class="badge badge-payment-success">Sudah ACC</span>
                  <?php else: ?>
                    <span class="badge badge-payment-rejected">Ditolak</span>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr>
              <td colspan="13" style="text-align:center;">Belum ada pesanan.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </main>

</body>
</html>