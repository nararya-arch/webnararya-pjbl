<?php
header('Content-Type: application/json');

$conn = new mysqli('localhost', 'root', '', 'sbhouse');

if ($conn->connect_error) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Koneksi database gagal'
    ]);
    exit;
}

$username = isset($_POST['username']) ? trim($_POST['username']) : '';
$email    = isset($_POST['email']) ? trim($_POST['email']) : '';
$password = isset($_POST['password']) ? trim($_POST['password']) : '';

if ($username == '' || $email == '' || $password == '') {
    echo json_encode([
        'status' => 'error',
        'message' => 'Semua field wajib diisi'
    ]);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Format email tidak valid'
    ]);
    exit;
}

$check = $conn->prepare("SELECT id FROM users WHERE username=? OR email=?");
$check->bind_param("ss", $username, $email);
$check->execute();
$result = $check->get_result();

if ($result->num_rows > 0) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Username atau Email sudah digunakan'
    ]);
    exit;
}

$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

$stmt = $conn->prepare("INSERT INTO users(username,email,password,created_at) VALUES(?,?,?,NOW())");
$stmt->bind_param("sss", $username, $email, $hashedPassword);

if ($stmt->execute()) {
    echo json_encode([
        'status' => 'success',
        'message' => 'Akun berhasil dibuat'
    ]);
} else {
    echo json_encode([
        'status' => 'error',
        'message' => $conn->error
    ]);
}

// Contoh response login berhasil
echo json_encode([
  "status" => "success",
  "username" => $row["username"],
  "role" => $row["role"]  // nilai: "admin" atau "user"
]);

$conn->close();
?>

