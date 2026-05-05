<?php
include "config.php";

$schedule_id = $_GET['schedule_id'] ?? 0;
$date = $_GET['date'] ?? '';

if (!$schedule_id || !$date) {
    echo json_encode([
        "outbound" => [],
        "return" => []
    ]);
    exit;
}

$outbound = [];
$return   = [];

$stmt = $conn->prepare("
    SELECT seat_outbound, seat_return 
    FROM bookings 
    WHERE (schedule_id = ? OR return_schedule_id = ?)
    AND flight_date = ?
");

$stmt->bind_param("iis", $schedule_id, $schedule_id, $date);
$stmt->execute();

$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {

    if (!empty($row['seat_outbound'])) {
        $outbound[] = $row['seat_outbound'];
    }

    if (!empty($row['seat_return'])) {
        $return[] = $row['seat_return'];
    }
}

echo json_encode([
    "outbound" => $outbound,
    "return"   => $return
]);

$stmt->close();
$conn->close();
?>