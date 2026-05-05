<?php
include "config.php";

$airline_id = intval($_GET['airline_id'] ?? 0);

if (!$airline_id) {
    echo json_encode([]);
    exit;
}

$query = "SELECT airport_id FROM airline_airports WHERE airline_id = $airline_id";
$res = $conn->query($query);

$airports = [];
while ($row = $res->fetch_assoc()) {
    $airports[] = (int)$row['airport_id'];
}

echo json_encode($airports);
?>
