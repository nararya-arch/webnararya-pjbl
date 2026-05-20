<?php
header("Content-Type: application/json");

// Koneksi ke database
$conn = new mysqli("localhost", "root", "", "sbhouse");

// Cek koneksi
if ($conn->connect_error) {
    echo json_encode([
        "success" => false,
        "message" => "Koneksi database gagal: " . $conn->connect_error
    ]);
    exit;
}

// Ambil order_id dari URL dan pastikan valid
$orderId = isset($_GET['order_id']) ? (int) $_GET['order_id'] : 0;

if ($orderId <= 0) {
    echo json_encode([
        "success" => false,
        "message" => "Order ID tidak valid atau tidak ditemukan"
    ]);
    exit;
}

// Query untuk mengambil status pesanan
$stmt = $conn->prepare("SELECT status, payment_status FROM orders WHERE id = ?");
$stmt->bind_param("i", $orderId);
$stmt->execute();
$result = $stmt->get_result();
$order = $result->fetch_assoc();

// Jika order tidak ditemukan
if (!$order) {
    echo json_encode([
        "success" => false,
        "message" => "Order tidak ditemukan dengan ID: " . $orderId
    ]);
    exit;
}

// Tentukan payment_status berdasarkan status dari admin
$paymentStatus = $order['payment_status'];
if ($order['status'] === 'selesai') {
    $paymentStatus = 'success';
} else if ($order['status'] === 'dibatalkan') {
    $paymentStatus = 'rejected';
}

// Kirimkan status pembayaran sebagai response
echo json_encode([
    "success" => true,
    "payment_status" => $paymentStatus
]);

// Tutup koneksi database
$conn->close();
?>