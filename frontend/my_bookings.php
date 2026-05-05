<?php
session_start();
include("../backend/config.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.html");
    exit;
}

$user_id = $_SESSION['user_id'];

// ==========================================
// MASSIVE QUERY: Get all details via Joins
// ==========================================
$query = "
    SELECT 
        b.id,
        b.reference,
        b.flight_date,
        b.total,
        b.status,
        b.payment_status,
        b.seat_outbound,
        b.seat_return,
        
        s_out.departure_time as out_dep,
        s_out.arrival_time as out_arr,
        f_out.airline as out_airline,
        a1_out.name as out_from,
        a2_out.name as out_to,
        
        s_ret.departure_time as ret_dep,
        s_ret.arrival_time as ret_arr,
        f_ret.airline as ret_airline,
        a1_ret.name as ret_from,
        a2_ret.name as ret_to
        
    FROM bookings b
    
    LEFT JOIN schedules s_out ON b.schedule_id = s_out.id
    LEFT JOIN flights f_out ON s_out.flight_id = f_out.id
    LEFT JOIN airports a1_out ON s_out.from_airport = a1_out.id
    LEFT JOIN airports a2_out ON s_out.to_airport = a2_out.id
    
    LEFT JOIN schedules s_ret ON b.return_schedule_id = s_ret.id
    LEFT JOIN flights f_ret ON s_ret.flight_id = f_ret.id
    LEFT JOIN airports a1_ret ON s_ret.from_airport = a1_ret.id
    LEFT JOIN airports a2_ret ON s_ret.to_airport = a2_ret.id
    
    WHERE b.user_id = $user_id 
    ORDER BY b.id DESC
";

$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Bookings - SkySync</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">

<style>
    body {
        font-family: 'Inter', sans-serif;
        background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.85)), url('../assets/images/plane.jpg') center/cover no-repeat fixed;
        margin: 0;
        min-height: 100vh;
        color: white;
    }

    .navbar {
        background: rgba(0,0,0,0.6) !important;
        position: static !important;
    }

    .container {
        max-width: 900px;
        margin: 50px auto;
        padding: 0 20px;
    }

    .page-title {
        font-size: 42px;
        font-weight: 800;
        margin-bottom: 40px;
        color: transparent;
        background: linear-gradient(135deg, #ffffff, #a8c0ff);
        -webkit-background-clip: text;
        text-shadow: 0 4px 15px rgba(0,0,0,0.3);
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .page-title i {
        font-size: 36px;
        color: #1e90ff;
        text-shadow: 0 0 20px rgba(30,144,255,0.6);
    }

    .booking-card {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(15px);
        -webkit-backdrop-filter: blur(15px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 16px;
        padding: 25px;
        margin-bottom: 30px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.3);
    }

    .booking-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 1px solid rgba(255,255,255,0.2);
        padding-bottom: 15px;
        margin-bottom: 20px;
    }

    .booking-ref {
        font-size: 20px;
        font-weight: 800;
        color: #1e90ff;
    }

    .badge {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .badge.active { background: rgba(46, 204, 113, 0.2); color: #2ecc71; border: 1px solid rgba(46, 204, 113, 0.4); }
    .badge.cancelled { background: rgba(231, 76, 60, 0.2); color: #e74c3c; border: 1px solid rgba(231, 76, 60, 0.4); }
    .badge.paid { background: rgba(52, 152, 219, 0.2); color: #3498db; border: 1px solid rgba(52, 152, 219, 0.4); }
    .badge.pending { background: rgba(241, 196, 15, 0.2); color: #f1c40f; border: 1px solid rgba(241, 196, 15, 0.4); }

    .trip-section {
        margin-bottom: 20px;
        padding: 15px;
        background: rgba(0,0,0,0.2);
        border-radius: 12px;
    }

    .trip-title {
        font-size: 14px;
        color: #aaa;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 15px;
        font-weight: 600;
    }

    .flight-details {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
    }

    .airline-info {
        flex: 1;
        min-width: 150px;
    }

    .airline-name {
        font-size: 18px;
        font-weight: bold;
        color: white;
    }

    .seat-info {
        font-size: 14px;
        color: #ddd;
        margin-top: 5px;
    }

    .route-info {
        flex: 2;
        display: flex;
        justify-content: space-between;
        align-items: center;
        min-width: 300px;
    }

    .time-city {
        text-align: center;
    }

    .time {
        font-size: 22px;
        font-weight: 800;
        color: white;
    }

    .city {
        font-size: 14px;
        color: #aaa;
        margin-top: 5px;
    }

    .flight-arrow {
        color: #1e90ff;
        font-size: 24px;
        opacity: 0.7;
    }

    .booking-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-top: 1px solid rgba(255,255,255,0.2);
        padding-top: 20px;
        margin-top: 20px;
    }

    .price {
        font-size: 28px;
        font-weight: 800;
        color: white;
    }

    .action-btn {
        background: linear-gradient(135deg, #1e90ff, #0066cc);
        color: white;
        padding: 12px 25px;
        border: none;
        border-radius: 8px;
        font-size: 16px;
        font-weight: bold;
        text-decoration: none;
        cursor: pointer;
        transition: 0.3s;
        box-shadow: 0 4px 15px rgba(30,144,255,0.4);
    }

    .action-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(30,144,255,0.6);
    }

    .action-btn.ticket-btn {
        background: rgba(255,255,255,0.1);
        border: 1px solid rgba(255,255,255,0.4);
        box-shadow: none;
    }

    .action-btn.ticket-btn:hover {
        background: rgba(255,255,255,0.2);
    }

    .no-bookings {
        text-align: center;
        padding: 50px;
        background: rgba(255,255,255,0.05);
        border-radius: 16px;
        font-size: 20px;
        color: #aaa;
    }

</style>
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px;">
        <h1 class="page-title" style="margin-bottom: 0;"><i>✈️</i> My Bookings</h1>
        <div style="display: flex; gap: 15px;">
            <a href="user_dashboard.php" class="action-btn" style="box-shadow: 0 4px 15px rgba(255,255,255,0.1); background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.3); backdrop-filter: blur(10px);">🔙 Dashboard</a>
            <a href="index.php" class="action-btn" style="box-shadow: 0 4px 15px rgba(255,255,255,0.1); background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.3); backdrop-filter: blur(10px);">🔍 Search Flights</a>
        </div>
    </div>

    <?php if($result->num_rows === 0): ?>
        <div class="no-bookings">
            ✈️ You haven't booked any flights yet. <br><br>
            <div style="display: flex; gap: 15px; justify-content: center;">
                <a href="user_dashboard.php" class="action-btn" style="background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.3); box-shadow: none;">🔙 Dashboard</a>
                <a href="index.php" class="action-btn">Search Flights</a>
            </div>
        </div>
    <?php else: ?>

        <?php while($row = $result->fetch_assoc()): ?>
            <div class="booking-card">
                
                <!-- HEADER -->
                <div class="booking-header">
                    <div class="booking-ref">
                        Reference: <?= $row['reference'] ?>
                        <div style="font-size:13px; color:#aaa; margin-top:5px; font-weight:400;">
                            Booked for: <?= date('M d, Y', strtotime($row['flight_date'])) ?>
                        </div>
                    </div>
                    <div style="display:flex; gap:10px;">
                        <span class="badge <?= strtolower($row['status']) ?>"><?= $row['status'] ?></span>
                    </div>
                </div>

                <!-- OUTBOUND FLIGHT -->
                <div class="trip-section">
                    <div class="trip-title">🛫 Outbound Flight</div>
                    <div class="flight-details">
                        <div class="airline-info">
                            <div class="airline-name"><?= $row['out_airline'] ?></div>
                            <div class="seat-info">Seat: <strong><?= $row['seat_outbound'] ?? 'Pending' ?></strong></div>
                        </div>
                        <div class="route-info">
                            <div class="time-city">
                                <div class="time"><?= date('h:i A', strtotime($row['out_dep'])) ?></div>
                                <div class="city"><?= $row['out_from'] ?></div>
                            </div>
                            <div class="flight-arrow">✈️</div>
                            <div class="time-city">
                                <div class="time"><?= date('h:i A', strtotime($row['out_arr'])) ?></div>
                                <div class="city"><?= $row['out_to'] ?></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- RETURN FLIGHT (IF EXISTS) -->
                <?php if(!empty($row['seat_return']) || !empty($row['ret_airline'])): ?>
                <div class="trip-section">
                    <div class="trip-title">🛬 Return Flight</div>
                    <div class="flight-details">
                        <div class="airline-info">
                            <div class="airline-name"><?= $row['ret_airline'] ?></div>
                            <div class="seat-info">Seat: <strong><?= $row['seat_return'] ?? 'Pending' ?></strong></div>
                        </div>
                        <div class="route-info">
                            <div class="time-city">
                                <div class="time"><?= date('h:i A', strtotime($row['ret_dep'])) ?></div>
                                <div class="city"><?= $row['ret_from'] ?></div>
                            </div>
                            <div class="flight-arrow">✈️</div>
                            <div class="time-city">
                                <div class="time"><?= date('h:i A', strtotime($row['ret_arr'])) ?></div>
                                <div class="city"><?= $row['ret_to'] ?></div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <!-- FOOTER -->
                <div class="booking-footer">
                    <div class="price" style="display:flex; flex-direction:column; gap:5px;">
                        <span class="money" data-base-price="<?= $row['total'] ?>"></span>
                        <span class="badge <?= strtolower($row['payment_status']) ?>" style="display:inline-block; width:max-content; font-size: 11px;">Payment: <?= $row['payment_status'] ?></span>
                    </div>
                    
                    <div class="actions">
                        <?php if($row['status'] === 'cancelled'): ?>
                            <span style="color: #aaa; font-style: italic;">Booking Cancelled</span>
                        <?php elseif($row['payment_status'] === 'pending'): ?>
                            <div style="display:flex; flex-direction:column; align-items:flex-end; gap:8px;">
                                <a href="payment.php?ref=<?= $row['reference'] ?>" class="action-btn">💳 Pay Now</a>
                            </div>
                        <?php else: ?>
                            <a href="ticket.php?ref=<?= $row['reference'] ?>" class="action-btn ticket-btn">🎟 View Ticket</a>
                        <?php endif; ?>
                    </div>
                </div>

            </div>
        <?php endwhile; ?>

    <?php endif; ?>

</div>

</body>
</html>