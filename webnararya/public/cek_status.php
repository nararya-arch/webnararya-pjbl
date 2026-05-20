<?php
header('Content-Type: application/json');

$conn = new mysqli("localhost", "root", "", "sbhouse");

if ($conn->connect_error) {
    echo json_encode(["status" => "error"]);
    exit;
}

$order_id = (int)($_GET['order_id'] ?? 0);

if ($order_id <= 0) {
    echo json_encode(["status" => "error"]);
    exit;
}

$stmt = $conn->prepare("SELECT status FROM orders WHERE id = ?");
$stmt->bind_param("i", $order_id);
$stmt->execute();
$result = $stmt->get_result();
$order = $result->fetch_assoc();

if (!$order) {
    echo json_encode(["status" => "error"]);
    exit;
}

echo json_encode(["status" => $order['status']]);
$conn->close();
?>