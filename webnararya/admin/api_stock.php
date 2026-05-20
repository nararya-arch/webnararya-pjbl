<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$conn = new mysqli("localhost", "root", "", "sbhouse");

if ($conn->connect_error) {
    echo json_encode(["status" => "error", "message" => "Koneksi gagal"]);
    exit;
}

$result = $conn->query("SELECT product_name, qty FROM stock");
$stocks = [];
while ($row = $result->fetch_assoc()) {
    $stocks[$row['product_name']] = (int)$row['qty'];
}

echo json_encode(["status" => "success", "data" => $stocks]);
$conn->close();
?>