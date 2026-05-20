<?php
$host = "localhost";
$username = "root";
$password = "";
$db_name = "sbhouse"; // Ganti dengan nama database yang sesuai

$conn = new mysqli($host, $username, $password, $db_name);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>