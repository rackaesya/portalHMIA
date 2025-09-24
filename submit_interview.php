<?php

// Tampilkan semua error untuk membantu debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// === KONFIGURASI DATABASE ===
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "portal_hmia";

// === MEMBUAT KONEKSI KE DATABASE ===
$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Koneksi ke database gagal: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $submitted_by = $_POST['submitted_by'] ?? '';
    $kating_name = $_POST['kating_name'] ?? '';
    $kating_nim = $_POST['kating_nim'] ?? '';
    $location = $_POST['location'] ?? '';
    $result = $_POST['result'] ?? '';

    if (empty($submitted_by) || empty($kating_name) || empty($kating_nim) || empty($location) || empty($result)) {
        // Jika ada data yang kosong, Anda bisa atur redirect ke halaman error jika diperlukan
        echo "Error: Semua field wajib diisi.";
        exit;
    }

    $stmt = $conn->prepare("INSERT INTO wawancara (submitted_by, kating_name, kating_nim, location, result) VALUES (?, ?, ?, ?, ?)");
    
    if ($stmt === false) {
        echo "Error saat menyiapkan statement: " . $conn->error;
        exit;
    }

    $stmt->bind_param("sssss", $submitted_by, $kating_name, $kating_nim, $location, $result);

    if ($stmt->execute()) {
        // === BARIS KODE BARU DI SINI ===
        // Arahkan kembali pengguna ke halaman utama (index.html) setelah sukses
        header('Location: index.html');
        exit; // Sangat penting: Hentikan eksekusi skrip setelah header
    } else {
        // Jika eksekusi gagal, tampilkan pesan error
        echo "Error saat mengeksekusi statement: " . $stmt->error;
    }

    $stmt->close();

} else {
    echo "Permintaan tidak valid. Hanya metode POST yang diizinkan.";
}

$conn->close();

?>