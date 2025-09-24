<?php
// Kredensial database
$servername = "localhost";
$username = "root"; // Username default XAMPP
$password = ""; // Kata sandi default XAMPP (kosong)
$dbname = "portal_hmia";

// Buat koneksi
$conn = new mysqli($servername, $username, $password, $dbname);

// Periksa koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>