<?php
session_start();
include "../backend/config.php";

if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit;
}

// KPIs
$res1 = $conn->query("SELECT COUNT(*) as total FROM bookings");
$totalBookings = ($res1) ? $res1->fetch_assoc()['total'] : 0;

$res2 = $conn->query("SELECT SUM(total) as revenue FROM bookings");
$totalRevenue = ($res2) ? $res2->fetch_assoc()['revenue'] ?? 0 : 0;

$res3 = $conn->query("SELECT AVG(total) as avg_rev FROM bookings");
$avgRevenue = ($res3) ? $res3->fetch_assoc()['avg_rev'] ?? 0 : 0;

// STATUS
$statusData = $conn->query("SELECT payment_status, COUNT(*) as total FROM bookings GROUP BY payment_status");
$statusLabels=[]; $statusCounts=[];
if ($statusData) {
    while($r=$statusData->fetch_assoc()){ $statusLabels[]=$r['payment_status']; $statusCounts[]=$r['total']; }
}

// BOOKINGS PER DAY
$daily = $conn->query("SELECT DATE(created_at) as d, COUNT(*) as t FROM bookings GROUP BY d ORDER BY d");
$days=[]; $dayCounts=[];
if ($daily) {
    while($r=$daily->fetch_assoc()){ $days[]=$r['d']; $dayCounts[]=$r['t']; }
}

// REVENUE PER DAY
$rev = $conn->query("SELECT DATE(created_at) as d, SUM(total) as t FROM bookings GROUP BY d ORDER BY d");
$revDays=[]; $revTotals=[];
if ($rev) {
    while($r=$rev->fetch_assoc()){ $revDays[]=$r['d']; $revTotals[]=$r['t']; }
}

// TOP CUSTOMERS
$topCustomers = $conn->query("SELECT name, COUNT(*) as total FROM bookings GROUP BY name ORDER BY total DESC LIMIT 5");

// ROUTES
$routes = $conn->query("
SELECT a1.name as f, a2.name as t, COUNT(*) as total
FROM bookings b
JOIN schedules s ON b.schedule_id=s.id
JOIN airports a1 ON s.from_airport=a1.id
JOIN airports a2 ON s.to_airport=a2.id
GROUP BY f,t ORDER BY total DESC LIMIT 5
");
?>

<?php include "layout/header.php"; ?>
<link rel="stylesheet" href="admin.css?v=<?= time() ?>">
<?php include "layout/sidebar.php"; ?>

<div class="main">

<h2>📊 Admin Dashboard</h2>

<div class="grid">

    <!-- KPI -->
    <div class="card small">
        <p>Total Bookings</p>
        <h2><?= $totalBookings ?></h2>
    </div>

    <div class="card small">
        <p>Total Revenue</p>
        <h2>$<?= number_format($totalRevenue) ?></h2>
    </div>

    <div class="card small">
        <p>Avg / Booking</p>
        <h2>$<?= number_format($avgRevenue,2) ?></h2>
    </div>

    <div class="card small">
        <p>Status Types</p>
        <h2><?= count($statusLabels) ?></h2>
    </div>

    <!-- CHARTS -->
    <div class="card">
        <h3>📈 Bookings</h3>
        <canvas id="bookingsChart"></canvas>
    </div>

    <div class="card">
        <h3>💰 Revenue</h3>
        <canvas id="revenueChart"></canvas>
    </div>

    <div class="card">
        <h3>🔥 Status</h3>
        <canvas id="statusChart"></canvas>
    </div>

    <!-- LISTS -->
    <div class="card list">
        <h3>🧑‍💼 Top Customers</h3>
        <?php while($c=$topCustomers->fetch_assoc()){ ?>
            <p><?= $c['name'] ?> (<?= $c['total'] ?>)</p>
        <?php } ?>
    </div>

    <div class="card list">
        <h3>✈ Routes</h3>
        <?php while($r=$routes->fetch_assoc()){ ?>
            <p><?= $r['f'] ?> → <?= $r['t'] ?> (<?= $r['total'] ?>)</p>
        <?php } ?>
    </div>

</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
// GLOBAL DEFAULTS FOR DARK THEME
Chart.defaults.color = '#ffffff';
Chart.defaults.borderColor = 'rgba(255, 255, 255, 0.1)';

// BOOKINGS
new Chart(document.getElementById('bookingsChart'), {
    type:'line',
    data:{
        labels: <?= json_encode($days) ?>,
        datasets:[{
            label: 'Bookings',
            data: <?= json_encode($dayCounts) ?>, 
            borderColor: '#f39c12',
            backgroundColor: 'rgba(243,156,18,0.2)',
            borderWidth:3, 
            tension:0.3,
            fill: true
        }]
    }
});

// REVENUE
new Chart(document.getElementById('revenueChart'), {
    type:'bar',
    data:{
        labels: <?= json_encode($revDays) ?>,
        datasets:[{
            label: 'Revenue ($)',
            data: <?= json_encode($revTotals) ?>,
            backgroundColor: '#e67e22',
            borderRadius: 5
        }]
    }
});

// STATUS
new Chart(document.getElementById('statusChart'), {
    type:'doughnut',
    data:{
        labels: <?= json_encode($statusLabels) ?>,
        datasets:[{
            data: <?= json_encode($statusCounts) ?>,
            backgroundColor: ['#f39c12', '#e67e22', '#d35400', '#f1c40f'],
            borderWidth: 0
        }]
    }
});
</script>

<style>

/* GRID */
.grid{
    display:grid;
    grid-template-columns: repeat(12,1fr);
    gap:15px;
}

/* CARDS */
.card{
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(15px);
    -webkit-backdrop-filter: blur(15px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    box-shadow: 0 10px 25px rgba(0,0,0,0.3);
    padding:20px;
    border-radius:16px;
}

/* SMALL KPI */
.small{
    grid-column: span 3;
    text-align:center;
    display: flex;
    flex-direction: column;
    justify-content: center;
}
.small p {
    color: #ddd;
    margin-bottom: 5px;
    font-size: 14px;
}
.small h2 {
    color: #f39c12;
    margin: 0;
}

/* CHARTS */
.card:not(.small):not(.list){
    grid-column: span 4;
}

/* LISTS */
.list{
    grid-column: span 6;
}

/* CHART SIZE */
canvas{
    max-height:180px;
}

</style>

<?php include "layout/footer.php"; ?>