<?php
session_start();
include "../backend/config.php";

if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit;
}

// ======================
// CANCEL
// ======================
if (isset($_POST['cancel_id'])) {
    $id = intval($_POST['cancel_id']);
    $reason = mysqli_real_escape_string($conn, $_POST['reason']);

    mysqli_query($conn, "
        UPDATE bookings 
        SET status='cancelled',
            cancelled_by='admin',
            cancel_reason='$reason'
        WHERE id=$id
    ");

    header("Location: admin.php");
    exit;
}

// ======================
// FILTERS
// ======================
$search   = $_GET['search'] ?? '';
$status   = $_GET['status'] ?? '';
$payment  = $_GET['payment'] ?? '';
$from     = $_GET['from'] ?? '';
$to       = $_GET['to'] ?? '';
$airline  = $_GET['airline'] ?? '';
$sort     = $_GET['sort'] ?? 'latest';

// ======================
// BASE QUERY
// ======================
$sql = "
SELECT 
    b.*,

    f.airline,

    -- OUTBOUND
    a1.name AS from_airport,
    a2.name AS to_airport,
    s.departure_time,
    s.arrival_time,

    -- RETURN (REAL)
    rs.departure_time AS return_departure,
    rs.arrival_time AS return_arrival,
    ra1.name AS return_from,
    ra2.name AS return_to,

    s.status AS flight_status

FROM bookings b

LEFT JOIN schedules s ON b.schedule_id = s.id
LEFT JOIN schedules rs ON b.return_schedule_id = rs.id

LEFT JOIN flights f ON s.flight_id = f.id

LEFT JOIN airports a1 ON s.from_airport = a1.id
LEFT JOIN airports a2 ON s.to_airport = a2.id

LEFT JOIN airports ra1 ON rs.from_airport = ra1.id
LEFT JOIN airports ra2 ON rs.to_airport = ra2.id

WHERE 1
";

// ======================
// APPLY FILTERS
// ======================
if ($search) {
    $s = mysqli_real_escape_string($conn, $search);
    $sql .= " AND (b.name LIKE '%$s%' OR b.email LIKE '%$s%' OR b.reference LIKE '%$s%')";
}

if ($status) {
    $sql .= " AND b.status='$status'";
}

if ($payment) {
    $sql .= " AND b.payment_status='$payment'";
}

if ($from) {
    $sql .= " AND a1.id=" . intval($from);
}

if ($to) {
    $sql .= " AND a2.id=" . intval($to);
}

if ($airline) {
    $sql .= " AND f.id=" . intval($airline);
}

// ======================
// SORT
// ======================
$sortMap = [
    "latest" => "b.id DESC",
    "oldest" => "b.id ASC",
    "price_high" => "b.total DESC",
    "price_low" => "b.total ASC",
    "time_asc" => "s.departure_time ASC",
    "time_desc" => "s.departure_time DESC"
];

$sql .= " ORDER BY " . ($sortMap[$sort] ?? "b.id DESC");

$result = mysqli_query($conn, $sql);

// dropdowns
$airports = mysqli_query($conn, "SELECT * FROM airports");
$airlines = mysqli_query($conn, "SELECT * FROM flights");
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin - Bookings</title>

<link rel="stylesheet" href="admin.css?v=<?= time() ?>">
</head>

<body>

<div class="layout">

    <?php include "layout/sidebar.php"; ?>

    <div class="main">

        <h2>📦 Bookings</h2>

<!-- FILTERS -->
<form class="filter-bar" style="display: flex; gap: 15px; flex-wrap: wrap; align-items: center; background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(15px); border: 1px solid rgba(255, 255, 255, 0.2); border-radius: 16px; padding: 20px; box-shadow: 0 15px 35px rgba(0,0,0,0.3); justify-content: center; margin-bottom: 30px;">
<input name="search" placeholder="Search..." value="<?= htmlspecialchars($search) ?>" style="flex: 1; min-width: 150px;">

<select name="status">
<option value="">Status</option>
<option value="active">Active</option>
<option value="cancelled">Cancelled</option>
</select>

<select name="payment">
<option value="">Payment</option>
<option value="paid">Paid</option>
<option value="pending">Pending</option>
<option value="failed">Failed</option>
</select>

<select name="from">
<option value="">From</option>
<?php while($a=mysqli_fetch_assoc($airports)){ ?>
<option value="<?= $a['id'] ?>"><?= $a['name'] ?></option>
<?php } ?>
</select>

<select name="to">
<option value="">To</option>
<?php mysqli_data_seek($airports,0); while($a=mysqli_fetch_assoc($airports)){ ?>
<option value="<?= $a['id'] ?>"><?= $a['name'] ?></option>
<?php } ?>
</select>

<select name="airline">
<option value="">Airline</option>
<?php while($f=mysqli_fetch_assoc($airlines)){ ?>
<option value="<?= $f['id'] ?>"><?= $f['airline'] ?></option>
<?php } ?>
</select>

<select name="sort">
<option value="latest">Latest</option>
<option value="price_high">Price High</option>
<option value="price_low">Price Low</option>
<option value="time_asc">Time ↑</option>
<option value="time_desc">Time ↓</option>
</select>

<button>Apply</button>
</form>

        <div class="table-box">
            <table>

<tr>
<th>ID</th>
<th>Airline</th>
<th>Route</th>
<th>Time</th>
<th>Flight</th>
<th>Trip</th>
<th>Name</th>
<th>Baggage</th>
<th>Total</th>
<th>Payment</th>
<th>Reference</th>
<th>Action</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?= $row['id'] ?></td>

<td><?= $row['airline'] ?></td>

<td class="left">

<div class="route-main">
<span style="color:#aaa; font-size:10px; display:block; letter-spacing:1px;">OUTBOUND</span>
✈ <?= $row['from_airport'] ?> → <?= $row['to_airport'] ?>
</div>

<?php if(!empty($row['seat_return'])){ ?>
<div class="route-main return" style="color:#888;">
<span style="color:#777; font-size:10px; display:block; margin-top:8px; letter-spacing:1px;">RETURN</span>
✈ <?= $row['to_airport'] ?> → <?= $row['from_airport'] ?>
</div>
<?php } ?>

</td>

<td>

<div class="time-main">
<span style="color:#aaa; font-size:10px; display:block; letter-spacing:1px;">OUTBOUND</span>
🕒 <?= $row['departure_time'] ?> - <?= $row['arrival_time'] ?>
</div>

<?php if(!empty($row['seat_return'])){ ?>
<div class="time-main return" style="color:#888;">
<span style="color:#777; font-size:10px; display:block; margin-top:8px; letter-spacing:1px;">RETURN</span>
🕒 <?= $row['return_departure'] ?> - <?= $row['return_arrival'] ?>
</div>
<?php } ?>

</td>

<td class="<?= $row['status']=='cancelled'?'flight-cancelled':'flight-active' ?>">
<?php
if($row['status']=='cancelled'){
    echo "Cancelled (Admin)";
    if($row['cancel_reason']){
        echo "<div class='sub'>".$row['cancel_reason']."</div>";
    }
}else{
    echo ucfirst($row['flight_status']);
}
?>
</td>

<td>
<?php if(!empty($row['seat_return'])){ ?>
<div class="trip-title">Round Trip</div>
<div class="seat">🛫 <?= $row['seat_outbound'] ?></div>
<div class="seat">🛬 <?= $row['seat_return'] ?></div>
<?php } else { ?>
<div class="trip-title">One Way</div>
<div class="seat">🛫 <?= $row['seat_outbound'] ?></div>
<?php } ?>
</td>

<td><?= $row['name'] ?></td>

<td>
<div style="font-size:13px; font-weight:600;">Outbound: <span style="color:#f39c12;"><?= 7 + (int)$row['baggage'] ?>kg</span></div>
<?php if(!empty($row['seat_return'])){ ?>
<div style="font-size:13px; font-weight:600; color:#888; margin-top:6px;">Return: <span style="color:#d35400;"><?= 7 + (int)$row['baggage_return'] ?>kg</span></div>
<?php } ?>
</td>

<td>$<?= $row['total'] ?></td>

<td>
<span class="badge <?= $row['payment_status'] ?>">
<?= ucfirst($row['payment_status']) ?>
</span>
</td>

<td><?= $row['reference'] ?></td>

<td>
<?php if($row['status']=='active'){ ?>
<form method="POST" class="action-form">
<input type="hidden" name="cancel_id" value="<?= $row['id'] ?>">
<select name="reason" required>
<option value="">Reason</option>
<option>Payment timeout</option>
<option>Customer request</option>
<option>Duplicate booking</option>
</select>
<button class="cancel-btn">Cancel</button>
</form>
<?php } else { echo "-"; } ?>
</td>

</tr>

<?php } ?>

            </table>
        </div>

    </div>
</div>

</body>
</html>