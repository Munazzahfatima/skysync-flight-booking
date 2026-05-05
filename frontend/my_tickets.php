<?php
session_start();
include("../backend/config.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.html");
    exit;
}

$user_id = $_SESSION['user_id'];

$result = $conn->query("
    SELECT * FROM bookings 
    WHERE user_id = $user_id AND payment_status='paid'
    ORDER BY id DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Tickets - SkySync</title>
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

.tickets-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 25px;
}

.ticket-card {
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(15px);
    -webkit-backdrop-filter: blur(15px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 20px;
    padding: 25px;
    box-shadow: 0 15px 35px rgba(0,0,0,0.3);
    display: flex;
    flex-direction: column;
    position: relative;
    overflow: hidden;
}

/* Decorative ticket notch */
.ticket-card::before, .ticket-card::after {
    content: '';
    position: absolute;
    width: 30px;
    height: 30px;
    background: rgba(0,0,0,0.75); /* matches body background approx */
    border-radius: 50%;
    top: 50%;
    transform: translateY(-50%);
}

.ticket-card::before {
    left: -15px;
}

.ticket-card::after {
    right: -15px;
}

.ref-id {
    font-size: 18px;
    font-weight: 800;
    color: #1e90ff;
    margin-bottom: 5px;
}

.date {
    font-size: 14px;
    color: #ccc;
    margin-bottom: 20px;
}

.info-row {
    display: flex;
    justify-content: space-between;
    margin-bottom: 10px;
    font-size: 15px;
}

.info-row span {
    color: #aaa;
}

.info-row strong {
    color: white;
}

.badge {
    display: inline-block;
    padding: 4px 10px;
    border-radius: 12px;
    font-size: 11px;
    font-weight: bold;
    text-transform: uppercase;
    background: rgba(46, 204, 113, 0.2);
    color: #2ecc71;
    border: 1px solid rgba(46, 204, 113, 0.4);
    margin-bottom: 20px;
    width: max-content;
}

.btn {
    margin-top: auto;
    width: 100%;
    padding: 12px;
    border: none;
    border-radius: 10px;
    background: linear-gradient(135deg, #1e90ff, #0066cc);
    color: white;
    font-weight: 800;
    font-size: 16px;
    cursor: pointer;
    transition: 0.3s;
    box-shadow: 0 8px 25px rgba(30,144,255,0.4);
}

.btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 30px rgba(30,144,255,0.6);
}

.no-tickets {
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(15px);
    border: 1px dashed rgba(255, 255, 255, 0.3);
    border-radius: 20px;
    padding: 50px;
    text-align: center;
    font-size: 18px;
    color: #aaa;
}

.header-actions {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 40px;
}
</style>
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container">

    <div class="header-actions">
        <h1 class="page-title" style="margin-bottom: 0;"><i>🎟</i> My Tickets</h1>
        <a href="user_dashboard.php" class="btn" style="width: auto; padding: 10px 20px; background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.3); box-shadow: none;">⬅ Dashboard</a>
    </div>

    <?php if($result->num_rows === 0): ?>
        <div class="no-tickets">
            You don't have any paid tickets yet.<br><br>
            <a href="my_bookings.php" style="color:#1e90ff;">Check your bookings</a> to complete payment.
        </div>
    <?php else: ?>
        <div class="tickets-grid">
            <?php while($row = $result->fetch_assoc()): ?>
                <div class="ticket-card">
                    <div class="ref-id"><?php echo htmlspecialchars($row['reference']); ?></div>
                    <div class="date">Booked for: <?php echo date("d M Y", strtotime($row['flight_date'])); ?></div>
                    
                    <span class="badge">Paid</span>

                    <div style="border-top: 1px dashed rgba(255,255,255,0.2); padding-top: 15px; margin-bottom: 15px;">
                        <div class="info-row">
                            <span>Outbound Seat:</span>
                            <strong><?php echo htmlspecialchars($row['seat_outbound'] ?: 'N/A'); ?></strong>
                        </div>
                        <?php if(!empty($row['seat_return'])): ?>
                        <div class="info-row">
                            <span>Return Seat:</span>
                            <strong><?php echo htmlspecialchars($row['seat_return']); ?></strong>
                        </div>
                        <?php endif; ?>
                    </div>

                    <a href="ticket.php?ref=<?php echo $row['reference']; ?>" style="text-decoration:none; margin-top:auto;">
                        <button class="btn">View Boarding Pass</button>
                    </a>
                </div>
            <?php endwhile; ?>
        </div>
    <?php endif; ?>

</div>

</body>
</html>