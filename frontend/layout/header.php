<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel</title>

    <!-- CHART JS -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
    body {
        margin:0;
        font-family: Arial, sans-serif;
        background: linear-gradient(135deg,#0b1d2a,#102c44);
        color: white;
    }

    /* LAYOUT */
    .layout {
        display:flex;
    }

    /* SIDEBAR */
    .sidebar {
        width:220px;
        height:100vh;
        background:#0b1d2a;
        padding:20px;
        position:fixed;
        top:0;
        left:0;
    }

    .sidebar h3 {
        color:#1e90ff;
        margin-bottom:30px;
    }

    .sidebar a {
        display:block;
        padding:12px;
        margin-bottom:10px;
        color:#ccc;
        text-decoration:none;
        border-radius:8px;
        transition:0.2s;
    }

    .sidebar a:hover,
    .sidebar a.active {
        background:#1e90ff;
        color:white;
    }

    /* MAIN CONTENT */
    .main {
        margin-left:240px;
        width:calc(100% - 240px);
        padding:20px;
    }

    /* GRID SYSTEM */
    .dashboard-grid {
        display: grid;
        grid-template-columns: repeat(12, 1fr);
        gap: 20px;
    }

    /* CARDS */
    .card {
        background: rgba(255,255,255,0.05);
        padding: 18px;
        border-radius: 12px;
        box-shadow: 0 0 10px rgba(0,0,0,0.2);
    }

    /* SMALL STATS */
    .stat {
        grid-column: span 3;
        text-align: center;
    }

    .stat h2 {
        margin-top: 10px;
        font-size: 26px;
    }

    /* CHART BOX */
    .chart {
        grid-column: span 6;
    }

    /* LIST BOX */
    .list-box {
        grid-column: span 3;
    }

    /* CANVAS FIX */
    canvas {
        width:100% !important;
        height:220px !important;
    }

    /* RESPONSIVE */
    @media (max-width: 1000px) {
        .stat { grid-column: span 6; }
        .chart { grid-column: span 12; }
        .list-box { grid-column: span 12; }
    }

    </style>
</head>

<body>

<div class="layout">

<!-- SIDEBAR -->
<div class="sidebar">
    <h3>✈ Admin</h3>

    <a href="admin_dashboard.php">🏠 Dashboard</a>
    <a href="admin_flights.php">✈ Flights</a>
    <a href="admin.php">📦 Bookings</a>
    <a href="logout.php">🚪 Logout</a>
</div>