<?php
include __DIR__ . "/config.php";
header('Content-Type: application/json');

// Get the minimum price from ISB (airport 1) to each destination
// We query the cheapest active future schedule for each route from Islamabad

$query = "
    SELECT 
        a_to.name  AS dest_name,
        a_to.code  AS dest_code,
        MIN(s.price) AS min_price
    FROM schedules s
    JOIN airports a_from ON s.from_airport = a_from.id
    JOIN airports a_to   ON s.to_airport   = a_to.id
    WHERE a_from.code = 'ISB'
      AND s.status = 'active'
      AND s.flight_date >= CURDATE()
    GROUP BY a_to.id
    ORDER BY a_to.name ASC
";

$result = $conn->query($query);
$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);
$conn->close();
?>
