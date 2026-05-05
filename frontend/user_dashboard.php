<?php
session_start();
include("../backend/config.php");

// ✅ PROTECT PAGE
if(!isset($_SESSION['user_id'])){
    header("Location: login.html");
    exit;
}

$user_id = $_SESSION['user_id'];

// ✅ GET USER
$user_query = $conn->query("SELECT name FROM users WHERE id = $user_id");
if($user_query->num_rows === 0){
    session_destroy();
    header("Location: login.html");
    exit;
}
$user = $user_query->fetch_assoc();

// ✅ GET LATEST BOOKING
$booking = $conn->query("
    SELECT b.*, s.departure_time, a1.name as from_city, a2.name as to_city
    FROM bookings b
    LEFT JOIN schedules s ON b.schedule_id = s.id
    LEFT JOIN airports a1 ON s.from_airport = a1.id
    LEFT JOIN airports a2 ON s.to_airport = a2.id
    WHERE b.user_id = $user_id 
    ORDER BY b.id DESC 
    LIMIT 1
");

$row = $booking->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Dashboard - SkySync</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">

<style>
body {
    margin: 0;
    font-family: 'Inter', sans-serif;
    background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.85)), url('../assets/images/plane.jpg') center/cover no-repeat fixed;
    color: white;
}

.container {
    width: 90%;
    max-width: 1000px;
    margin: 40px auto;
}

.welcome-header {
    margin-bottom: 40px;
    font-size: 32px;
    font-weight: 800;
}

.welcome-header span {
    color: #1e90ff;
}

.dashboard-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 30px;
}

.card {
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(15px);
    -webkit-backdrop-filter: blur(15px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    color: white;
    padding: 30px;
    border-radius: 20px;
    position: relative;
    box-shadow: 0 15px 35px rgba(0,0,0,0.3);
    display: flex;
    flex-direction: column;
}

.card h3 {
    margin-top: 0;
    font-size: 22px;
    font-weight: 800;
    margin-bottom: 10px;
}

.card p {
    color: #ddd;
    margin-bottom: 25px;
    font-size: 15px;
}

.btn {
    margin-top: auto;
    padding: 14px 20px;
    border: none;
    border-radius: 12px;
    font-weight: 800;
    font-size: 16px;
    cursor: pointer;
    transition: all 0.3s ease;
    text-align: center;
    text-decoration: none;
    width: 100%;
}

.btn.primary {
    background: linear-gradient(135deg, #1e90ff, #0066cc);
    color: white;
    box-shadow: 0 8px 25px rgba(30,144,255,0.4);
}

.btn.primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 30px rgba(30,144,255,0.6);
}

.btn.success {
    background: rgba(46, 204, 113, 0.2);
    color: #2ecc71;
    border: 1px solid rgba(46, 204, 113, 0.4);
    cursor: default;
}

.badge {
    position: absolute;
    top: 30px;
    right: 30px;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 800;
    letter-spacing: 1px;
    text-transform: uppercase;
}

.badge.paid {
    background: rgba(46, 204, 113, 0.2);
    color: #2ecc71;
    border: 1px solid rgba(46, 204, 113, 0.4);
}

.badge.pending {
    background: rgba(255, 193, 7, 0.2);
    color: #ffc107;
    border: 1px solid rgba(255, 193, 7, 0.4);
}

.flight-info-box {
    background: rgba(0, 0, 0, 0.2);
    border: 1px dashed rgba(255, 255, 255, 0.3);
    padding: 20px;
    border-radius: 12px;
    margin-bottom: 25px;
    font-size: 14px;
    line-height: 1.8;
}

.flight-info-box strong {
    font-size: 16px;
    color: #1e90ff;
    display: block;
    margin-bottom: 5px;
}
</style>

</head>

<body>

<?php include 'navbar.php'; ?>

<div class="container">

    <div class="welcome-header">
        Welcome back, <span><?php echo htmlspecialchars($user['name']); ?></span> 👋
    </div>

    <div class="dashboard-grid">
        <!-- PAYMENT / LATEST BOOKING -->
        <?php if($row){ ?>
        <div class="card" style="grid-column: 1 / -1;">

            <h3>💳 Latest Booking Status</h3>
            <p>Here is the status of your most recent flight booking.</p>

            <!-- STATUS -->
            <?php if($row['payment_status'] == 'paid'){ ?>
                <span class="badge paid">Paid</span>
            <?php } else { ?>
                <span class="badge pending">Pending</span>
            <?php } ?>
            
            <!-- FLIGHT DETAILS -->
            <div class="flight-info-box">
                <strong>Flight Route:</strong>
                ✈️ <?php echo htmlspecialchars($row['from_city']) . " &rarr; " . htmlspecialchars($row['to_city']); ?><br>
                📅 <?php echo date("d M Y", strtotime($row['flight_date'])); ?> &nbsp;|&nbsp; 🕒 <?php echo date("H:i", strtotime($row['departure_time'])); ?><br>
                🔖 Reference ID: <?php echo $row['reference']; ?>
            </div>

            <?php if($row['payment_status'] == 'pending'){ ?>
                <a href="payment.php?ref=<?php echo $row['reference']; ?>" style="text-decoration: none;">
                    <button class="btn primary">💳 Pay Now</button>
                </a>
            <?php } else { ?>
                <button class="btn success" disabled>✅ Payment Completed</button>
            <?php } ?>

        </div>
        <?php } ?>

        <!-- TICKETS -->
        <div class="card">
            <h3>🎟 Boarding Passes</h3>
            <p>Access your boarding passes for upcoming flights that have been fully paid for.</p>

            <a href="my_tickets.php" style="text-decoration: none; margin-top: auto;">
                <button class="btn primary">View Tickets</button>
            </a>
        </div>

        <!-- BOOKINGS -->
        <div class="card">
            <h3>📋 Booking History</h3>
            <p>Check the status of all your past and present bookings, including unpaid reservations.</p>

            <a href="my_bookings.php" style="text-decoration: none; margin-top: auto;">
                <button class="btn primary">View Bookings</button>
            </a>
        </div>
    </div>

</div>

</body>
</html>