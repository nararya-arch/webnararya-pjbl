<?php
include "koneksi.php";
?>

<h1>ADMIN PANEL</h1>

<h2>Daftar Order</h2>

<table border="1" cellpadding="10">
<tr>
  <th>ID</th>
  <th>User</th>
  <th>Total</th>
  <th>Note</th>
  <th>Waktu</th>
  <th>Detail</th>
</tr>

<?php
$query = mysqli_query($conn, "
  SELECT orders.*, users.username 
  FROM orders 
  JOIN users ON orders.user_id = users.id
  ORDER BY orders.id DESC
");

while ($row = mysqli_fetch_assoc($query)) {
  echo "<tr>
    <td>{$row['id']}</td>
    <td>{$row['username']}</td>
    <td>{$row['total']}</td>
    <td>{$row['note']}</td>
    <td>{$row['created_at']}</td>
    <td>
      <a href='detail.php?id={$row['id']}'>Lihat</a>
    </td>
  </tr>";
}
?>
</table>