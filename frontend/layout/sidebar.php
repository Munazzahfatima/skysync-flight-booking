<div class="sidebar">
    <h3>✈ SkySync Admin</h3>

    <?php if (!empty($_SESSION['admin_name'])): ?>
        <div style="font-size:12px; color:rgba(255,255,255,0.5); margin-bottom:18px; padding:0 4px;">
            👤 <?= htmlspecialchars($_SESSION['admin_name']) ?>
        </div>
    <?php endif; ?>

    <a href="admin_dashboard.php" class="<?= basename($_SERVER['PHP_SELF'])=='admin_dashboard.php'?'active':'' ?>">🏠 Dashboard</a>

    <a href="admin_flights.php" class="<?= basename($_SERVER['PHP_SELF'])=='admin_flights.php'?'active':'' ?>">✈ Flights</a>

    <a href="admin.php" class="<?= basename($_SERVER['PHP_SELF'])=='admin.php'?'active':'' ?>">📦 Bookings</a>

    <a href="admin_logout.php">🚪 Logout</a>
</div>