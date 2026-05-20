<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "sbhouse";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

$username = "admin";
$passwordAsli = "admin123";
$passwordHash = password_hash($passwordAsli, PASSWORD_DEFAULT);

/* Pastikan tabel admin ada */
$conn->query("
    CREATE TABLE IF NOT EXISTS admin (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(100) NOT NULL,
        password VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )
");

/* Hapus akun admin lama agar tidak bentrok */
$stmtDelete = $conn->prepare("DELETE FROM admin WHERE username = ?");
$stmtDelete->bind_param("s", $username);
$stmtDelete->execute();

/* Buat akun admin baru */
$stmt = $conn->prepare("INSERT INTO admin (username, password) VALUES (?, ?)");
$stmt->bind_param("ss", $username, $passwordHash);

if ($stmt->execute()) {
    echo "<h2>Akun admin berhasil di-reset!</h2>";
    echo "<p>Username: <strong>admin</strong></p>";
    echo "<p>Password: <strong>admin123</strong></p>";
    echo "<p><a href='login.php'>Klik di sini untuk login</a></p>";
    echo "<p><strong>Setelah berhasil login, hapus file buat_admin.php ini.</strong></p>";
} else {
    echo "Gagal membuat admin: " . $stmt->error;
}
?>