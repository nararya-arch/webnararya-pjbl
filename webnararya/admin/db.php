<?php
session_start();

$conn = new mysqli("localhost", "root", "", "sbhouse");

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

function requireAdmin() {
    if (!isset($_SESSION['admin'])) {
        header("Location: login.php");
        exit;
    }
}
?>