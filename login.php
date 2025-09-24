<?php
include 'config.php';

$nim = $_POST['nim'];
$password = $_POST['password'];

$stmt = $conn->prepare("SELECT nim, nama, role FROM users WHERE nim = ? AND password = ?");
$stmt->bind_param("ss", $nim, $password);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
    echo json_encode(["status" => "success", "user" => $user]);
} else {
    echo json_encode(["status" => "error", "message" => "NIM atau Password salah!"]);
}

$stmt->close();
$conn->close();
?>