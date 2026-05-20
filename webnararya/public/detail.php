<?php
include "koneksi.php";

$id = $_GET["id"];

$query = mysqli_query($conn, "
  SELECT * FROM order_items WHERE order_id='$id'
");
?>

<h2>Detail Order</h2>

<table border="1" cellpadding="10">
<tr>
  <th>Produk</th>
  <th>Harga</th>
  <th>Qty</th>
</tr>

<?php
while ($row = mysqli_fetch_assoc($query)) {
  echo "<tr>
    <td>{$row['product_name']}</td>
    <td>{$row['price']}</td>
    <td>{$row['qty']}</td>
  </tr>";
}
?>
</table>