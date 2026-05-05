<?php
session_start();
include "config.php";

// ======================
// 🔁 AUTO SEAT FUNCTION
// ======================
function getRandomSeat($conn, $schedule_id, $date, $column){

    $rows = 6;
    $cols = ['A','B','C','D','E','F'];

    $allSeats = [];

    foreach($cols as $c){
        for($r=1; $r<=$rows; $r++){
            $allSeats[] = $c.$r;
        }
    }

    $field = ($column == "seat_return") ? "return_schedule_id" : "schedule_id";

    $stmt = $conn->prepare("
        SELECT $column as seat 
        FROM bookings 
        WHERE $field=? AND flight_date=?
    ");

    $stmt->bind_param("is", $schedule_id, $date);
    $stmt->execute();

    $result = $stmt->get_result();

    $booked = [];

    while($row = $result->fetch_assoc()){
        if(!empty($row['seat'])){
            $booked[] = $row['seat'];
        }
    }

    $available = array_values(array_diff($allSeats, $booked));

    if(empty($available)){
        return null;
    }

    return $available[array_rand($available)];
}

// ======================
// READ JSON INPUT
// ======================
$data = json_decode(file_get_contents("php://input"), true);

if (!$data) {
    echo "No data received";
    exit;
}

// ======================
// GET DATA
// ======================
$user_id            = $_SESSION['user_id'] ?? null;
$schedule_id        = intval($data['schedule_id'] ?? 0);
$return_schedule_id = !empty($data['return_schedule_id']) ? intval($data['return_schedule_id']) : null;

$flight_date = $data['flight_date'] ?? date('Y-m-d');

$name  = trim($data['name'] ?? '');
$email = trim($data['email'] ?? '');
$phone = trim($data['phone'] ?? '');
$cnic  = trim($data['cnic'] ?? '');

$seat_outbound = $data['seat_outbound'] ?? null;
$seat_return   = $data['seat_return'] ?? null;

// ✅ FIXED (frontend sends single baggage field)
$baggage = intval($data['baggage'] ?? 0);
$baggage_return = intval($data['baggage_return'] ?? 0);

// ✅ DEFAULT payment (frontend sets later)
$payment_status = $data['payment_status'] ?? 'pending';

// ======================
// VALIDATION
// ======================
if (!$schedule_id || !$name || !$email) {
    echo "Missing required fields";
    exit;
}

// Email format
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "Invalid email address";
    exit;
}

// Phone: must have at least 7 digits (after stripping non-digits)
$phoneDigits = preg_replace('/\D/', '', $phone);
if (strlen($phoneDigits) < 7 || strlen($phoneDigits) > 15) {
    echo "Invalid phone number";
    exit;
}

// CNIC (13 digits) or Passport (6-9 alphanumeric)
$cnicClean = preg_replace('/\D/', '', $cnic);
$isValidCNIC     = strlen($cnicClean) === 13;
$isValidPassport = preg_match('/^[A-Z0-9]{6,9}$/i', trim($cnic));
if (!$isValidCNIC && !$isValidPassport) {
    echo "Invalid CNIC or Passport number";
    exit;
}

// ======================
// 🎯 AUTO ASSIGN SEATS
// ======================
if (empty($seat_outbound)) {
    $seat_outbound = getRandomSeat($conn, $schedule_id, $flight_date, "seat_outbound");
}

if ($return_schedule_id && empty($seat_return)) {
    $seat_return = getRandomSeat($conn, $return_schedule_id, $flight_date, "seat_return");
}

// ======================
// 🚫 CHECK DUPLICATE SEATS
// ======================
if ($seat_outbound) {
    $check = $conn->prepare("
        SELECT id FROM bookings 
        WHERE schedule_id=? AND flight_date=? AND seat_outbound=?
    ");
    $check->bind_param("iss", $schedule_id, $flight_date, $seat_outbound);
    $check->execute();

    if ($check->get_result()->num_rows > 0) {
        echo "Outbound seat already booked";
        exit;
    }
}

if ($return_schedule_id && $seat_return) {
    $check2 = $conn->prepare("
        SELECT id FROM bookings 
        WHERE return_schedule_id=? AND flight_date=? AND seat_return=?
    ");
    $check2->bind_param("iss", $return_schedule_id, $flight_date, $seat_return);
    $check2->execute();

    if ($check2->get_result()->num_rows > 0) {
        echo "Return seat already booked";
        exit;
    }
}

// ======================
// 💰 GET PRICES
// ======================
$stmt1 = $conn->prepare("SELECT price FROM schedules WHERE id=?");
$stmt1->bind_param("i", $schedule_id);
$stmt1->execute();
$outbound = $stmt1->get_result()->fetch_assoc();

if (!$outbound) {
    echo "Invalid outbound flight";
    exit;
}

$outbound_price = (int)$outbound['price'];

$return_price = 0;

if ($return_schedule_id) {
    $stmt2 = $conn->prepare("SELECT price FROM schedules WHERE id=?");
    $stmt2->bind_param("i", $return_schedule_id);
    $stmt2->execute();

    $ret = $stmt2->get_result()->fetch_assoc();

    if (!$ret) {
        echo "Invalid return flight";
        exit;
    }

    $return_price = (int)$ret['price'];
}

// ======================
// 💵 TOTAL
// ======================
$seat_cost = 0;
if (!empty($data['seat_outbound'])) $seat_cost += 5000;
if (!empty($data['seat_return'])) $seat_cost += 5000;

$total = $outbound_price + $return_price + $baggage + $baggage_return + $seat_cost;

// ======================
// 🔑 GENERATE UNIQUE REFERENCE
// ======================
$reference = "REF" . time() . rand(100,999);

// ======================
// INSERT BOOKING
// ======================
$stmt = $conn->prepare("
    INSERT INTO bookings 
    (user_id, schedule_id, return_schedule_id, flight_date, name, email, phone, cnic,
     seat_outbound, seat_return, baggage, baggage_return, total, reference, status, payment_status)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'active', ?)
");

if(!$stmt){
    echo "Prepare failed: " . $conn->error;
    exit;
}

// ✅ FIXED TYPES (VERY IMPORTANT)
$stmt->bind_param(
    "iiisssssssiiiss",
    $user_id,
    $schedule_id,
    $return_schedule_id,
    $flight_date,
    $name,
    $email,
    $phone,
    $cnic,
    $seat_outbound,
    $seat_return,
    $baggage,
    $baggage_return,
    $total,
    $reference,
    $payment_status
);

// ======================
// EXECUTE
// ======================
if ($stmt->execute()) {
    echo $reference;
} else {
    echo "DB Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>