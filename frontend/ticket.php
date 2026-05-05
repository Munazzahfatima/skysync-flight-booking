<?php
session_start();
include "../backend/config.php";

// ======================
// AUTH GUARD
// ======================
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html?redirect=" . urlencode("ticket.php?ref=" . ($_GET['ref'] ?? '')));
    exit;
}

// ======================
// GET REFERENCE
// ======================
$reference = $_GET['ref'] ?? '';

if (!$reference) {
    die("Invalid access");
}

// ======================
// FETCH BOOKING
// ======================
$stmt = $conn->prepare("
SELECT 
    b.*,

    f1.airline AS airline_out,
    s1.departure_time AS dep_out,
    s1.arrival_time AS arr_out,

    f2.airline AS airline_ret,
    s2.departure_time AS dep_ret,
    s2.arrival_time AS arr_ret

FROM bookings b

JOIN schedules s1 ON b.schedule_id = s1.id
JOIN flights f1 ON s1.flight_id = f1.id

LEFT JOIN schedules s2 ON b.return_schedule_id = s2.id
LEFT JOIN flights f2 ON s2.flight_id = f2.id

WHERE b.reference = ?
");

if (!$stmt) {
    die("SQL Error: " . $conn->error);
}

$stmt->bind_param("s", $reference);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("Ticket not found");
}

$data = $result->fetch_assoc();


// ======================
// 🔐 PAYMENT PROTECTION
// ======================
if($data['payment_status'] !== 'paid'){
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Payment Required</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
<style>
body{
    margin: 0;
    font-family: 'Inter', sans-serif;
    background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.85)), url('../assets/images/plane.jpg') center/cover no-repeat fixed;
    color:white;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}
.box{
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(15px);
    -webkit-backdrop-filter: blur(15px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    padding:40px;
    border-radius:20px;
    text-align:center;
    width:350px;
    box-shadow: 0 15px 35px rgba(0,0,0,0.4);
}
.btn{
    margin-top:20px;
    padding:15px;
    width: 100%;
    background: linear-gradient(135deg,#1e90ff,#0066cc);
    color:white;
    border:none;
    border-radius:10px;
    font-weight: bold;
    font-size: 16px;
    cursor:pointer;
    transition: 0.3s;
    box-shadow: 0 8px 25px rgba(30,144,255,0.4);
}
.btn:hover{
    transform: translateY(-2px);
    box-shadow: 0 10px 30px rgba(30,144,255,0.6);
}
</style>
</head>
<body>

<div class="box">
    <h2 style="margin-top:0; font-size:24px;">🔒 Payment Required</h2>
    <p style="color:#ddd; margin-bottom: 25px;">Please complete your payment to view and print your ticket.</p>

    <a href="payment.php?ref=<?php echo $data['reference']; ?>" style="text-decoration:none;">
        <button class="btn">💳 Pay Now</button>
    </a>
</div>

</body>
</html>
<?php
exit;
}

// ======================
// REAL DATA (NO RANDOM)
// ======================
$seat_out = $data['seat_outbound'] ?: '-';
$seat_ret = $data['seat_return'] ?: '-';

$baggage = max(7, (int)$data['baggage']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Your Ticket - <?php echo $data['reference']; ?></title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
<style>
body {
    margin: 0;
    font-family: 'Inter', sans-serif;
    background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.85)), url('../assets/images/plane.jpg') center/cover no-repeat fixed;
    color: white;
    display: flex;
    justify-content: center;
    padding: 60px 20px;
}

.wrapper {
    width: 100%;
    max-width: 800px;
}

.ticket {
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 20px;
    padding: 35px;
    margin-bottom: 30px;
    box-shadow: 0 15px 35px rgba(0,0,0,0.4);
}

.ticket-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 1px dashed rgba(255,255,255,0.3);
    padding-bottom: 20px;
    margin-bottom: 25px;
}

.ticket-header h2 {
    margin: 0;
    font-size: 24px;
    font-weight: 800;
    color: white;
}

.badge {
    padding: 6px 15px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: bold;
    letter-spacing: 1px;
    background: rgba(46, 204, 113, 0.2);
    color: #2ecc71;
    border: 1px solid rgba(46, 204, 113, 0.4);
}

.ref {
    color: #1e90ff;
    font-weight: 800;
    font-size: 18px;
    margin-top: 10px;
    display: block;
}

.row {
    display: flex;
    justify-content: space-between;
    margin-bottom: 25px;
    gap: 20px;
}

.col {
    flex: 1;
}

.label {
    color: #aaa;
    font-size: 12px;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 5px;
}

.value {
    font-weight: 600;
    font-size: 16px;
    color: white;
}

.value.large {
    font-size: 20px;
    font-weight: 800;
    color: #1e90ff;
}

.divider {
    border-top: 1px dashed rgba(255,255,255,0.2);
    margin: 25px 0;
}

.print-btn {
    width: 100%;
    padding: 18px;
    border: none;
    background: linear-gradient(135deg,#1e90ff,#0066cc);
    color: white;
    border-radius: 12px;
    cursor: pointer;
    font-weight: 800;
    font-size: 18px;
    transition: 0.3s;
    box-shadow: 0 8px 25px rgba(30,144,255,0.4);
}

.print-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 30px rgba(30,144,255,0.6);
}

.header-nav {
    display: flex;
    justify-content: space-between;
    margin-bottom: 30px;
}

.back-btn {
    color: white;
    text-decoration: none;
    font-weight: 600;
    background: rgba(255,255,255,0.1);
    padding: 10px 20px;
    border-radius: 8px;
    border: 1px solid rgba(255,255,255,0.2);
    transition: 0.3s;
}

.back-btn:hover {
    background: rgba(255,255,255,0.2);
}

/* ================= PRINT STYLES ================= */
@media print {
    body {
        background: white;
        color: black;
        padding: 0;
    }
    
    .ticket {
        background: white;
        border: 2px solid #ccc;
        box-shadow: none;
        backdrop-filter: none;
        page-break-inside: avoid;
        margin-bottom: 20px;
    }
    
    .ticket-header {
        border-bottom: 2px solid #000;
    }

    .ticket-header h2 {
        color: black;
    }
    
    .label {
        color: #666;
    }

    .value {
        color: black;
    }
    
    .divider {
        border-top: 2px dashed #ccc;
    }
    
    .print-btn, .header-nav, .badge {
        display: none !important;
    }
}
</style>
</head>

<body>

<div class="wrapper">

<div class="header-nav">
    <a href="my_bookings.php" class="back-btn">⬅ Back to Bookings</a>
</div>

<!-- ================= OUTBOUND ================= -->
<div class="ticket">
    <div class="ticket-header">
        <div>
            <h2>✈ Outbound Ticket</h2>
            <span class="ref"><?php echo $data['reference']; ?></span>
        </div>
        <span class="badge">PAID</span>
    </div>

    <div class="row">
        <div class="col">
            <div class="label">Passenger</div>
            <div class="value large"><?php echo htmlspecialchars($data['name']); ?></div>
        </div>
        <div class="col" style="text-align: right;">
            <div class="label">Airline</div>
            <div class="value"><?php echo htmlspecialchars($data['airline_out']); ?></div>
        </div>
    </div>

    <div class="row">
        <div class="col">
            <div class="label">Departure</div>
            <div class="value">
                <?php echo date("d M Y", strtotime($data['dep_out'])); ?><br>
                <span style="font-size:24px; font-weight:800; color:#1e90ff;"><?php echo date("h:i A", strtotime($data['dep_out'])); ?></span>
            </div>
        </div>
        <div class="col" style="text-align: right;">
            <div class="label">Arrival</div>
            <div class="value">
                <?php echo date("d M Y", strtotime($data['arr_out'])); ?><br>
                <span style="font-size:24px; font-weight:800; color:#1e90ff;"><?php echo date("h:i A", strtotime($data['arr_out'])); ?></span>
            </div>
        </div>
    </div>

    <div class="divider"></div>

    <div class="row">
        <div class="col">
            <div class="label">Seat</div>
            <div class="value large"><?php echo $seat_out; ?></div>
        </div>
        <div class="col" style="text-align: right;">
            <div class="label">Baggage Allowance</div>
            <div class="value"><?php echo $baggage; ?> kg</div>
        </div>
    </div>

    <div class="divider"></div>

    <div class="row" style="margin-bottom:0;">
        <div class="col">
            <div class="label">Email</div>
            <div class="value" style="font-size:14px; font-weight:400;"><?php echo htmlspecialchars($data['email']); ?></div>
        </div>
        <div class="col" style="text-align: right;">
            <div class="label">Phone</div>
            <div class="value" style="font-size:14px; font-weight:400;"><?php echo htmlspecialchars($data['phone']); ?></div>
        </div>
    </div>
</div>


<!-- ================= RETURN ================= -->
<?php if (!empty($data['return_schedule_id'])) { ?>
<div class="ticket">
    <div class="ticket-header">
        <div>
            <h2>🔁 Return Ticket</h2>
            <span class="ref"><?php echo $data['reference']; ?></span>
        </div>
        <span class="badge">PAID</span>
    </div>

    <div class="row">
        <div class="col">
            <div class="label">Passenger</div>
            <div class="value large"><?php echo htmlspecialchars($data['name']); ?></div>
        </div>
        <div class="col" style="text-align: right;">
            <div class="label">Airline</div>
            <div class="value"><?php echo htmlspecialchars($data['airline_ret']) ?: "N/A"; ?></div>
        </div>
    </div>

    <div class="row">
        <div class="col">
            <div class="label">Departure</div>
            <div class="value">
                <?php echo $data['dep_ret'] ? date("d M Y", strtotime($data['dep_ret'])) : "-"; ?><br>
                <span style="font-size:24px; font-weight:800; color:#1e90ff;"><?php echo $data['dep_ret'] ? date("h:i A", strtotime($data['dep_ret'])) : "-"; ?></span>
            </div>
        </div>
        <div class="col" style="text-align: right;">
            <div class="label">Arrival</div>
            <div class="value">
                <?php echo $data['arr_ret'] ? date("d M Y", strtotime($data['arr_ret'])) : "-"; ?><br>
                <span style="font-size:24px; font-weight:800; color:#1e90ff;"><?php echo $data['arr_ret'] ? date("h:i A", strtotime($data['arr_ret'])) : "-"; ?></span>
            </div>
        </div>
    </div>

    <div class="divider"></div>

    <div class="row" style="margin-bottom:0;">
        <div class="col">
            <div class="label">Seat</div>
            <div class="value large"><?php echo $seat_ret; ?></div>
        </div>
        <div class="col" style="text-align: right;">
            <div class="label">Baggage Allowance</div>
            <div class="value"><?php echo $baggage; ?> kg</div>
        </div>
    </div>
</div>
<?php } ?>


<!-- ================= TOTAL ================= -->
<div class="ticket" style="display:flex; justify-content:space-between; align-items:center; padding: 25px 35px;">
    <h2 style="margin:0; font-size:20px;">💳 Payment Summary</h2>
    <div style="text-align:right;">
        <div class="label" style="margin-bottom:0;">Total Paid</div>
        <div class="value large" style="font-size:28px;"><span class="money" data-base-price="<?php echo $data['total']; ?>"></span></div>
    </div>
</div>

<button class="print-btn" onclick="window.print()">🖨 Print Tickets</button>

</div>

<script src="../assets/js/currency.js"></script>
</body>
</html>