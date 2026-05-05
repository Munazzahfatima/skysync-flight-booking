<?php
if(session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Ensure $conn is available if we want to query the DB. If not, use session name.
$user_name = $_SESSION['user_name'] ?? null;

// Fallback to database query if session name isn't set but user_id is.
if(!$user_name && isset($_SESSION['user_id']) && isset($conn)){
    $u_id = $_SESSION['user_id'];
    $u_query = $conn->query("SELECT name FROM users WHERE id = $u_id");
    if($u_query && $u_query->num_rows > 0) {
        $u_row = $u_query->fetch_assoc();
        $user_name = $u_row['name'];
        $_SESSION['user_name'] = $user_name; // Cache it
    }
}

// Redirect logic: after login, send user back to whatever page they were on.
// index.php is intentional — logged-in users see the search form there.
$current_page = basename($_SERVER['PHP_SELF']);
$qs = $_SERVER['QUERY_STRING'] ? '&' . $_SERVER['QUERY_STRING'] : '';
$redirect_url = "login.html?redirect=" . urlencode($current_page) . $qs;
?>

<!-- NAVBAR -->
<div class="navbar" style="display: flex; justify-content: space-between; align-items: center; padding: 15px 30px; background: rgba(0,0,0,0.2);">
    <div class="logo">
        <a href="index.php" style="text-decoration:none; color:white; font-size: 36px; font-weight: 800; letter-spacing: -1px;">SkySync ✈️</a>
    </div>
    <div class="nav-links">
        <?php if(isset($_SESSION['user_id'])): ?>
            <span style="color: white; margin-right: 15px; font-weight: bold;">👤 <?php echo htmlspecialchars($user_name ?? 'User'); ?></span>
            <a href="user_dashboard.php" style="color: #1e90ff; text-decoration: none; margin-right: 15px; background: white; padding: 8px 15px; border-radius: 5px; font-weight: bold; font-size: 14px;">Dashboard</a>
            <a href="../backend/logout.php" style="color: #ff4d4d; text-decoration: none; margin-right: 15px; background: rgba(255,255,255,0.1); padding: 8px 15px; border-radius: 5px; font-weight: bold; font-size: 14px;">Logout</a>
        <?php else: ?>
            <a href="<?php echo $redirect_url; ?>" style="color: white; text-decoration: none; margin-right: 15px; background: rgba(255,255,255,0.15); border: 1px solid rgba(255,255,255,0.4); padding: 8px 20px; border-radius: 5px; font-weight: bold; font-size: 14px; backdrop-filter: blur(10px);">🔑 Login</a>
        <?php endif; ?>
    </div>
</div>

<!-- CURRENCY CONVERTER -->
<script src="../assets/js/currency.js"></script>
