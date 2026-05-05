<?php
session_start();
include "config.php";

header('Content-Type: application/json');

// Must be logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(null);
    exit;
}

$ref = $_GET['ref'] ?? '';

if (!$ref) {
    echo json_encode(null);
    exit;
}

// Use prepared statement to prevent SQL injection
$stmt = $conn->prepare("SELECT * FROM bookings WHERE reference = ? AND user_id = ?");
$stmt->bind_param("si", $ref, $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();

if (!$result || $result->num_rows == 0) {
    echo json_encode(null);
    exit;
}

$row = $result->fetch_assoc();
echo json_encode($row);

$stmt->close();
$conn->close();
?>