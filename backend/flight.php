<?php
include __DIR__ . "/config.php";

header('Content-Type: application/json');

// ======================
// GET PARAMS
// ======================
$from        = intval($_GET['from'] ?? 0);
$to          = intval($_GET['to'] ?? 0);
$date        = $_GET['date'] ?? date('Y-m-d');
$return_date = $_GET['return_date'] ?? null;   // null = one-way
$is_one_way  = ($return_date === null);

if (!$from || !$to) {
    echo json_encode(['flights' => []]);
    exit;
}

$now = date('Y-m-d H:i:s');

// ======================
// ONE-WAY: only departure leg
// ======================
if ($is_one_way) {
    $query = "
    SELECT
        d.id  AS dep_schedule_id,
        f_d.airline AS dep_airline,
        d.from_airport AS dep_from,
        d.to_airport   AS dep_to,
        a1.name AS dep_from_city,
        a2.name AS dep_to_city,
        d.flight_date      AS dep_date,
        d.departure_time   AS dep_time,
        d.arrival_time     AS dep_arr_time,
        d.price            AS dep_price,
        d.price            AS total_price,
        NULL AS ret_schedule_id,
        NULL AS ret_airline,
        NULL AS ret_date,
        NULL AS ret_time,
        NULL AS ret_arr_time,
        NULL AS ret_price
    FROM schedules d
    JOIN flights  f_d ON d.flight_id    = f_d.id
    JOIN airports a1  ON d.from_airport = a1.id
    JOIN airports a2  ON d.to_airport   = a2.id
    WHERE d.from_airport = ?
      AND d.to_airport   = ?
      AND d.flight_date BETWEEN DATE_SUB(?, INTERVAL 3 DAY) AND DATE_ADD(?, INTERVAL 3 DAY)
      AND d.status = 'active'
      AND CONCAT(d.flight_date, ' ', d.departure_time) > ?
    ORDER BY d.flight_date ASC, d.departure_time ASC
    LIMIT 100
    ";

    $stmt = $conn->prepare($query);
    $stmt->bind_param("iisss", $from, $to, $date, $date, $now);
    $stmt->execute();
    $res = $stmt->get_result();

    $data = [];
    while ($row = $res->fetch_assoc()) {
        $row['is_exact'] = ($row['dep_date'] === $date);
        $data[] = $row;
    }

    echo json_encode(['flights' => $data]);
    $stmt->close();
    $conn->close();
    exit;
}

// ======================
// ROUND-TRIP: paired departure + return legs
// ======================
$query = "
SELECT 
    d.id as dep_schedule_id,
    f_d.airline as dep_airline,
    d.from_airport as dep_from,
    d.to_airport as dep_to,
    a1.name AS dep_from_city,
    a2.name AS dep_to_city,
    d.flight_date as dep_date,
    d.departure_time as dep_time,
    d.arrival_time as dep_arr_time,
    d.price as dep_price,
    
    r.id as ret_schedule_id,
    f_r.airline as ret_airline,
    r.flight_date as ret_date,
    r.departure_time as ret_time,
    r.arrival_time as ret_arr_time,
    r.price as ret_price,
    
    (d.price + r.price) as total_price
FROM schedules d
JOIN schedules r ON d.to_airport = r.from_airport AND d.from_airport = r.to_airport
JOIN flights f_d ON d.flight_id = f_d.id
JOIN flights f_r ON r.flight_id = f_r.id
JOIN airports a1 ON d.from_airport = a1.id
JOIN airports a2 ON d.to_airport = a2.id
WHERE d.from_airport = ? AND d.to_airport = ?
  AND d.flight_date BETWEEN DATE_SUB(?, INTERVAL 3 DAY) AND DATE_ADD(?, INTERVAL 3 DAY)
  AND r.flight_date BETWEEN DATE_SUB(?, INTERVAL 3 DAY) AND DATE_ADD(?, INTERVAL 3 DAY)
  AND d.status = 'active' AND r.status = 'active'
  AND CONCAT(d.flight_date, ' ', d.departure_time) > ?
  AND CONCAT(r.flight_date, ' ', r.departure_time) > CONCAT(d.flight_date, ' ', d.arrival_time)
ORDER BY total_price ASC, d.departure_time ASC
LIMIT 100
";

$stmt = $conn->prepare($query);
$stmt->bind_param("iisssss", $from, $to, $date, $date, $return_date, $return_date, $now);
$stmt->execute();
$res = $stmt->get_result();

$data = [];
while ($row = $res->fetch_assoc()) {
    $row['is_exact'] = ($row['dep_date'] === $date && $row['ret_date'] === $return_date) ? true : false;
    $data[] = $row;
}

echo json_encode(['flights' => $data]);

$stmt->close();
$conn->close();
?>