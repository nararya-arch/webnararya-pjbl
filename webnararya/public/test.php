<?php
echo "TEST MASUK";

$host = "localhost";
$user = "root";
$password = "";
$db = "sbhouse";

$conn = mysqli_connect($host, $user, $password, $db);

if (!$conn) {
  die("ERROR: " . mysqli_connect_error());
}

echo " - Koneksi berhasil!";
?>

