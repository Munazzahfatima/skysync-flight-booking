<?php
session_start();
include "config.php";

// Must be logged in
if (!isset($_SESSION['user_id'])) {
    echo "";
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

$reference = $data['reference'] ?? '';
$status    = $data['payment_status'] ?? 'pending';

if (!$reference) {
    echo "";
    exit;
}

// Verify this booking belongs to the logged-in user before updating
$check = $conn->prepare("SELECT id FROM bookings WHERE reference = ? AND user_id = ?");
$check->bind_param("si", $reference, $_SESSION['user_id']);
$check->execute();
if ($check->get_result()->num_rows === 0) {
    echo ""; // Booking doesn't belong to this user
    exit;
}
$check->close();

if ($status === "paid") {
    $stmt = $conn->prepare("UPDATE bookings SET payment_status='paid', status='confirmed' WHERE reference = ?");
} else {
    $stmt = $conn->prepare("UPDATE bookings SET payment_status='pending' WHERE reference = ?");
}

$stmt->bind_param("s", $reference);
$stmt->execute();
$stmt->close();

echo $reference;

$conn->close();
?>