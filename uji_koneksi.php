<?php
// Aktifkan laporan kesalahan
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>Mulai Uji Koneksi Database</h2>";

// Kredensial Database
$servername = "localhost";
$username = "root"; 
$password = ""; 
$dbname = "portal_hmia";

// Buat koneksi ke database
$conn = new mysqli($servername, $username, $password, $dbname);

// Periksa apakah koneksi berhasil
if ($conn->connect_error) {
    die("<h3>Koneksi GAGAL!</h3>" . "Pesan Error: " . $conn->connect_error);
}

echo "<h3>Koneksi BERHASIL!</h3>";

// Data Uji Coba (dummy)
$submittedBy = "121499999";
$katingName = "Kating Uji Coba";
$katingNim = "121490000";
$location = "Lokasi Uji Coba";
$result = "Hasil Uji Coba";
$timestamp = date('Y-m-d H:i:s');

// Perintah SQL untuk memasukkan data
$sql = "INSERT INTO interviews (submittedBy, katingName, katingNim, location, result, timestamp) 
VALUES ('$submittedBy', '$katingName', '$katingNim', '$location', '$result', '$timestamp')";

// Eksekusi perintah SQL
if ($conn->query($sql) === TRUE) {
    echo "<h3>Data BERHASIL dimasukkan ke tabel 'interviews'!</h3>";
} else {
    echo "<h3>Gagal memasukkan data!</h3>" . "Pesan Error: " . $conn->error;
}

// Tutup koneksi
$conn->close();
?>