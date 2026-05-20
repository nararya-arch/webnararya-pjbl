<?php
header("Content-Type: application/json");

$conn = new mysqli("localhost", "root", "", "sbhouse");

if ($conn->connect_error) {
    echo json_encode([
        "success" => false,
        "message" => "Koneksi database gagal: " . $conn->connect_error
    ]);
    exit;
}

// Baca data dari FormData
$username          = trim($_POST['name'] ?? '');
$customerWhatsapp  = trim($_POST['customer_whatsapp'] ?? '-');
$total             = (int)($_POST['total'] ?? 0);
$note              = trim($_POST['orderNote'] ?? '-');
$paymentMethod     = trim($_POST['payment_method'] ?? '');
$paymentNote       = trim($_POST['paymentNote'] ?? '-');
$items             = json_decode($_POST['orderItems'] ?? '[]', true);

// Validasi data utama
if ($username === '' || $total <= 0 || empty($items)) {
    echo json_encode([
        "success" => false,
        "message" => "Data pesanan belum lengkap"
    ]);
    exit;
}

// Validasi metode pembayaran
if (!in_array($paymentMethod, ['ovo', 'bank', 'cash'])) {
    echo json_encode([
        "success" => false,
        "message" => "Metode pembayaran tidak valid"
    ]);
    exit;
}

// OVO dan Bank wajib ada WhatsApp
if (($paymentMethod === 'ovo' || $paymentMethod === 'bank') && $customerWhatsapp === '-') {
    echo json_encode([
        "success" => false,
        "message" => "Nomor WhatsApp wajib diisi"
    ]);
    exit;
}

// Upload bukti transfer
$buktiPath = null;

if (isset($_FILES['bukti_transfer']) && $_FILES['bukti_transfer']['error'] === 0) {
    $allowedExt = ['jpg', 'jpeg', 'png', 'webp'];
    $ext = strtolower(pathinfo($_FILES['bukti_transfer']['name'], PATHINFO_EXTENSION));

    if (!in_array($ext, $allowedExt)) {
        echo json_encode([
            "success" => false,
            "message" => "Format bukti transfer harus JPG, JPEG, PNG, atau WEBP"
        ]);
        exit;
    }

    $uploadDir = "../uploads/bukti/";

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $filename = "bukti_" . time() . "_" . rand(100, 999) . "." . $ext;
    $target   = $uploadDir . $filename;

    if (move_uploaded_file($_FILES['bukti_transfer']['tmp_name'], $target)) {
        $buktiPath = "uploads/bukti/" . $filename;
    }
}

// OVO dan Bank wajib upload bukti
if (($paymentMethod === 'ovo' || $paymentMethod === 'bank') && $buktiPath === null) {
    echo json_encode([
        "success" => false,
        "message" => "Bukti transfer wajib diupload"
    ]);
    exit;
}

$status        = "pending";
$paymentStatus = "pending";
$finalNote     = $note;

if ($paymentNote !== '-') {
    $finalNote .= " | Payment note: " . $paymentNote;
}

$conn->begin_transaction();

try {
    /*
      1. Cek stok dulu
    */
    foreach ($items as $item) {
        $productName = trim($item['name'] ?? '');
        $qty         = (int)($item['qty'] ?? 0);

        if ($productName === '' || $qty <= 0) {
            throw new Exception("Data item tidak valid.");
        }

        $checkStock = $conn->prepare("
            SELECT qty FROM stock WHERE product_name = ? FOR UPDATE
        ");

        if (!$checkStock) {
            throw new Exception("Query cek stok error: " . $conn->error);
        }

        $checkStock->bind_param("s", $productName);
        $checkStock->execute();

        $stockResult = $checkStock->get_result();
        $stockData   = $stockResult->fetch_assoc();

        if (!$stockData) {
            throw new Exception("Stok untuk produk '$productName' belum tersedia di admin.");
        }

        if ((int)$stockData['qty'] < $qty) {
            throw new Exception("Stok produk '$productName' tidak cukup. Sisa stok: " . $stockData['qty']);
        }
    }

    /*
      2. Simpan data order
    */
    $stmt = $conn->prepare("
        INSERT INTO orders 
        (total, note, status, username, customer_whatsapp, payment_method, payment_status, bukti_transfer, created_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())
    ");

    if (!$stmt) {
        throw new Exception("Query orders error: " . $conn->error);
    }

    $stmt->bind_param(
        "isssssss",
        $total,
        $finalNote,
        $status,
        $username,
        $customerWhatsapp,
        $paymentMethod,
        $paymentStatus,
        $buktiPath
    );

    $stmt->execute();
    $orderId = $conn->insert_id;

    /*
      3. Simpan detail item
    */
    $itemStmt = $conn->prepare("
        INSERT INTO order_items (order_id, product_name, price, qty)
        VALUES (?, ?, ?, ?)
    ");

    if (!$itemStmt) {
        throw new Exception("Query order_items error: " . $conn->error);
    }

    /*
      4. Kurangi stok
    */
    $updateStock = $conn->prepare("
        UPDATE stock SET qty = qty - ? WHERE product_name = ?
    ");

    if (!$updateStock) {
        throw new Exception("Query update stok error: " . $conn->error);
    }

    foreach ($items as $item) {
        $productName = trim($item['name'] ?? '');
        $qty         = (int)($item['qty'] ?? 0);
        $price       = (int)($item['price'] ?? 0);

        if ($productName !== '' && $qty > 0 && $price > 0) {
            $itemStmt->bind_param("isii", $orderId, $productName, $price, $qty);
            $itemStmt->execute();

            $updateStock->bind_param("is", $qty, $productName);
            $updateStock->execute();
        }
    }

    $conn->commit();

    echo json_encode([
        "success"  => true,
        "message"  => "Pesanan berhasil dibuat",
        "order_id" => $orderId
    ]);

} catch (Exception $e) {
    $conn->rollback();

    echo json_encode([
        "success" => false,
        "message" => $e->getMessage()
    ]);
}

$conn->close();
?>