<?php
session_start();
include("../backend/config.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SkySync ✈️ — Book Flights Worldwide</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700;900&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<style>
/* ============================================================
   RESET & BASE
============================================================ */
*, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }
html { scroll-behavior: smooth; }
body {
  font-family: 'DM Sans', sans-serif;
  background: #0a0e1a;
  color: #fff;
  overflow-x: hidden;
}
a { text-decoration: none; color: inherit; }

/* ============================================================
   CSS VARIABLES
============================================================ */
:root {
  --navy:   #0a0e1a;
  --navy2:  #0f1628;
  --gold:   #c9a84c;
  --gold2:  #e8c96a;
  --glass:  rgba(255,255,255,0.07);
  --glass-border: rgba(255,255,255,0.12);
  --text-muted: rgba(255,255,255,0.6);
}

/* ============================================================
   NAVBAR
============================================================ */
.ss-nav {
  position: fixed;
  top: 0; left: 0; right: 0;
  z-index: 1000;
  padding: 0 60px;
  height: 72px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  background: transparent;
  transition: background 0.4s, backdrop-filter 0.4s, box-shadow 0.4s;
}
.ss-nav.scrolled {
  background: rgba(10,14,26,0.92);
  backdrop-filter: blur(20px);
  -webkit-backdrop-filter: blur(20px);
  box-shadow: 0 2px 30px rgba(0,0,0,0.5);
}
.ss-nav-logo {
  font-family: 'Playfair Display', serif;
  font-size: 26px;
  font-weight: 700;
  color: #fff;
  letter-spacing: -0.5px;
  display: flex;
  align-items: center;
  gap: 8px;
}
.ss-nav-logo span { color: var(--gold); }
.ss-nav-links {
  display: flex;
  align-items: center;
  gap: 36px;
}
.ss-nav-links a {
  font-size: 14px;
  font-weight: 500;
  color: rgba(255,255,255,0.8);
  transition: color 0.2s;
  letter-spacing: 0.3px;
}
.ss-nav-links a:hover { color: var(--gold); }
.ss-nav-right {
  display: flex;
  align-items: center;
  gap: 16px;
}
.ss-currency {
  background: var(--glass);
  border: 1px solid var(--glass-border);
  color: #fff;
  padding: 7px 14px;
  border-radius: 8px;
  font-size: 13px;
  font-family: 'DM Sans', sans-serif;
  cursor: pointer;
  outline: none;
  backdrop-filter: blur(10px);
}
.ss-currency option { background: #0f1628; color: #fff; }
.ss-login-btn {
  background: var(--gold);
  color: #0a0e1a;
  padding: 9px 22px;
  border-radius: 8px;
  font-size: 14px;
  font-weight: 700;
  transition: background 0.2s, transform 0.2s;
  white-space: nowrap;
}
.ss-login-btn:hover { background: var(--gold2); transform: translateY(-1px); }
.ss-user-pill {
  display: flex;
  align-items: center;
  gap: 10px;
}
.ss-user-pill span {
  font-size: 14px;
  font-weight: 600;
  color: rgba(255,255,255,0.9);
}
.ss-dash-btn {
  background: var(--gold);
  color: #0a0e1a;
  padding: 8px 18px;
  border-radius: 8px;
  font-size: 13px;
  font-weight: 700;
  transition: 0.2s;
}
.ss-dash-btn:hover { background: var(--gold2); }
.ss-logout-btn {
  background: rgba(255,77,77,0.15);
  border: 1px solid rgba(255,77,77,0.3);
  color: #ff6b6b;
  padding: 8px 18px;
  border-radius: 8px;
  font-size: 13px;
  font-weight: 600;
  transition: 0.2s;
}
.ss-logout-btn:hover { background: rgba(255,77,77,0.25); }

/* ============================================================
   HERO
============================================================ */
.ss-hero {
  min-height: 100vh;
  position: relative;
  display: flex;
  align-items: center;
  justify-content: center;
  background: linear-gradient(160deg, rgba(10,14,26,0.55) 0%, rgba(10,14,26,0.75) 60%, rgba(10,14,26,0.92) 100%),
              url('../assets/images/plane.jpg') center/cover no-repeat;
}
.ss-hero-overlay {
  position: absolute; inset: 0;
  background: radial-gradient(ellipse at 60% 40%, rgba(201,168,76,0.08) 0%, transparent 60%);
  pointer-events: none;
}
.ss-hero-content {
  position: relative;
  z-index: 2;
  width: 100%;
  max-width: 1100px;
  padding: 120px 40px 80px;
  display: flex;
  flex-direction: column;
  align-items: center;
  text-align: center;
}
.ss-eyebrow {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  background: rgba(201,168,76,0.12);
  border: 1px solid rgba(201,168,76,0.3);
  color: var(--gold);
  font-size: 12px;
  font-weight: 600;
  letter-spacing: 2px;
  text-transform: uppercase;
  padding: 6px 16px;
  border-radius: 20px;
  margin-bottom: 24px;
}
.ss-hero-h1 {
  font-family: 'Playfair Display', serif;
  font-size: clamp(42px, 6vw, 72px);
  font-weight: 900;
  line-height: 1.1;
  margin-bottom: 20px;
  max-width: 820px;
}
.ss-hero-h1 .gold-word {
  color: var(--gold);
  font-style: italic;
}
.ss-hero-sub {
  font-size: 18px;
  font-weight: 400;
  color: rgba(255,255,255,0.7);
  max-width: 560px;
  line-height: 1.7;
  margin-bottom: 40px;
}

/* Role cards */
.ss-role-cards {
  display: flex;
  gap: 16px;
  margin-bottom: 48px;
  flex-wrap: wrap;
  justify-content: center;
}
.ss-role-card {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 12px 28px;
  border-radius: 50px;
  font-size: 15px;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.3s;
  text-decoration: none;
}
.ss-role-card.customer {
  background: rgba(201,168,76,0.15);
  border: 1.5px solid rgba(201,168,76,0.5);
  color: var(--gold2);
}
.ss-role-card.customer:hover {
  background: rgba(201,168,76,0.28);
  transform: translateY(-3px);
  box-shadow: 0 8px 24px rgba(201,168,76,0.2);
}
.ss-role-card.admin {
  background: rgba(255,255,255,0.07);
  border: 1.5px solid rgba(255,255,255,0.2);
  color: rgba(255,255,255,0.9);
}
.ss-role-card.admin:hover {
  background: rgba(255,255,255,0.14);
  transform: translateY(-3px);
  box-shadow: 0 8px 24px rgba(0,0,0,0.3);
}

/* Search widget */
.ss-search-widget {
  width: 100%;
  max-width: 960px;
  background: rgba(255,255,255,0.06);
  backdrop-filter: blur(24px);
  -webkit-backdrop-filter: blur(24px);
  border: 1px solid rgba(255,255,255,0.12);
  border-radius: 20px;
  padding: 28px 32px;
  box-shadow: 0 20px 60px rgba(0,0,0,0.4);
  overflow: visible;
}
.ss-trip-tabs {
  display: flex;
  gap: 4px;
  background: rgba(0,0,0,0.25);
  border-radius: 10px;
  padding: 4px;
  width: fit-content;
  margin-bottom: 22px;
}
.ss-trip-tab {
  padding: 8px 20px;
  border-radius: 7px;
  font-size: 13px;
  font-weight: 600;
  cursor: pointer;
  color: rgba(255,255,255,0.55);
  transition: all 0.25s;
  user-select: none;
}
.ss-trip-tab.active {
  background: var(--gold);
  color: #0a0e1a;
}
.ss-search-row {
  display: flex;
  flex-wrap: wrap;
  gap: 10px;
  align-items: flex-end;
}
.ss-search-row .ss-field {
  flex: 1;
  min-width: 140px;
}
.ss-search-row .ss-swap-btn {
  flex-shrink: 0;
}
.ss-search-row .ss-search-btn {
  flex-shrink: 0;
}
.ss-field {
  position: relative;
  display: flex;
  flex-direction: column;
}
.ss-field-label {
  font-size: 10px;
  font-weight: 700;
  letter-spacing: 1.5px;
  text-transform: uppercase;
  color: var(--gold);
  margin-bottom: 6px;
  padding-left: 14px;
}
.ss-field input {
  background: rgba(255,255,255,0.08);
  border: 1px solid rgba(255,255,255,0.15);
  border-radius: 10px;
  padding: 13px 14px 13px 40px;
  font-size: 14px;
  font-weight: 500;
  font-family: 'DM Sans', sans-serif;
  color: #fff;
  outline: none;
  transition: border-color 0.2s, background 0.2s;
  width: 100%;
}
.ss-field input::placeholder { color: rgba(255,255,255,0.4); }
.ss-field input:focus {
  border-color: var(--gold);
  background: rgba(255,255,255,0.12);
}
.ss-field-icon {
  position: absolute;
  bottom: 13px;
  left: 13px;
  font-size: 16px;
  pointer-events: none;
}
.ss-swap-btn {
  width: 38px;
  height: 38px;
  background: rgba(201,168,76,0.15);
  border: 1px solid rgba(201,168,76,0.35);
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  font-size: 16px;
  color: var(--gold);
  transition: all 0.3s;
  margin-top: 22px;
  flex-shrink: 0;
}
.ss-swap-btn:hover {
  background: rgba(201,168,76,0.3);
  transform: rotate(180deg);
}
.ss-search-btn {
  background: linear-gradient(135deg, var(--gold), #b8922e);
  color: #0a0e1a;
  border: none;
  padding: 13px 28px;
  border-radius: 10px;
  font-size: 15px;
  font-weight: 700;
  font-family: 'DM Sans', sans-serif;
  cursor: pointer;
  transition: all 0.25s;
  margin-top: 22px;
  white-space: nowrap;
}
.ss-search-btn:hover {
  background: linear-gradient(135deg, var(--gold2), var(--gold));
  transform: translateY(-2px);
  box-shadow: 0 8px 24px rgba(201,168,76,0.35);
}

/* Autocomplete dropdown */
.ss-dropdown {
  position: absolute;
  top: calc(100% + 6px);
  left: 0;
  right: 0;
  background: #0f1628;
  border: 1px solid rgba(255,255,255,0.12);
  border-radius: 12px;
  box-shadow: 0 16px 40px rgba(0,0,0,0.5);
  max-height: 280px;
  overflow-y: auto;
  z-index: 9999;
  display: none;
  list-style: none;
  scrollbar-width: thin;
  scrollbar-color: rgba(201,168,76,0.4) transparent;
}
.ss-dropdown::-webkit-scrollbar {
  width: 5px;
}
.ss-dropdown::-webkit-scrollbar-track {
  background: transparent;
}
.ss-dropdown::-webkit-scrollbar-thumb {
  background: rgba(201,168,76,0.4);
  border-radius: 10px;
}
.ss-dropdown li {
  padding: 11px 16px;
  display: flex;
  align-items: center;
  gap: 12px;
  cursor: pointer;
  border-bottom: 1px solid rgba(255,255,255,0.06);
  transition: background 0.15s;
}
.ss-dropdown li:last-child { border-bottom: none; }
.ss-dropdown li:hover { background: rgba(201,168,76,0.1); }
.ss-dropdown li .dd-icon { font-size: 16px; color: var(--gold); }
.ss-dropdown li .dd-name { font-size: 14px; font-weight: 600; color: #fff; }
.ss-dropdown li .dd-sub { font-size: 12px; color: rgba(255,255,255,0.5); }

/* ============================================================
   STATS BAR
============================================================ */
.ss-stats {
  background: var(--navy2);
  border-top: 1px solid rgba(255,255,255,0.06);
  border-bottom: 1px solid rgba(255,255,255,0.06);
  padding: 36px 60px;
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 20px;
  position: relative;
  z-index: 1;
}
.ss-stat {
  text-align: center;
  padding: 20px;
  border-right: 1px solid rgba(255,255,255,0.07);
}
.ss-stat:last-child { border-right: none; }
.ss-stat-num {
  font-family: 'Playfair Display', serif;
  font-size: 42px;
  font-weight: 700;
  color: var(--gold);
  line-height: 1;
  margin-bottom: 6px;
}
.ss-stat-label {
  font-size: 13px;
  font-weight: 500;
  color: rgba(255,255,255,0.55);
  letter-spacing: 0.5px;
}

/* ============================================================
   SECTION SHARED
============================================================ */
.ss-section {
  padding: 100px 60px;
}
.ss-section-label {
  font-size: 11px;
  font-weight: 700;
  letter-spacing: 3px;
  text-transform: uppercase;
  color: var(--gold);
  margin-bottom: 14px;
}
.ss-section-title {
  font-family: 'Playfair Display', serif;
  font-size: clamp(32px, 4vw, 48px);
  font-weight: 700;
  line-height: 1.2;
  max-width: 560px;
}
.ss-section-title .gold-word { color: var(--gold); font-style: italic; }

/* ============================================================
   FEATURES
============================================================ */
.ss-features { background: var(--navy); }
.ss-features-header {
  display: flex;
  justify-content: space-between;
  align-items: flex-end;
  margin-bottom: 60px;
  flex-wrap: wrap;
  gap: 20px;
}
.ss-features-sub {
  max-width: 380px;
  font-size: 15px;
  color: rgba(255,255,255,0.55);
  line-height: 1.7;
}
.ss-features-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 24px;
}
.ss-feat-card {
  background: var(--glass);
  border: 1px solid var(--glass-border);
  border-radius: 18px;
  padding: 32px 28px;
  transition: transform 0.3s, box-shadow 0.3s, border-color 0.3s;
}
.ss-feat-card:hover {
  transform: translateY(-8px);
  box-shadow: 0 20px 50px rgba(0,0,0,0.4);
  border-color: rgba(201,168,76,0.3);
}
.ss-feat-icon {
  font-size: 36px;
  margin-bottom: 18px;
  display: block;
}
.ss-feat-title {
  font-family: 'Playfair Display', serif;
  font-size: 20px;
  font-weight: 600;
  margin-bottom: 10px;
}
.ss-feat-desc {
  font-size: 14px;
  color: rgba(255,255,255,0.55);
  line-height: 1.7;
}

/* ============================================================
   DESTINATIONS
============================================================ */
.ss-destinations { background: var(--navy2); }
.ss-dest-header {
  display: flex;
  justify-content: space-between;
  align-items: flex-end;
  margin-bottom: 48px;
  flex-wrap: wrap;
  gap: 20px;
}
.ss-dest-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 20px;
}
.ss-dest-card {
  position: relative;
  border-radius: 16px;
  overflow: hidden;
  aspect-ratio: 3/4;
  cursor: pointer;
}
.ss-dest-card img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: transform 0.5s;
}
.ss-dest-card:hover img { transform: scale(1.08); }
.ss-dest-overlay {
  position: absolute;
  inset: 0;
  background: linear-gradient(to top, rgba(10,14,26,0.9) 0%, transparent 55%);
}
.ss-dest-info {
  position: absolute;
  bottom: 20px;
  left: 20px;
  right: 20px;
}
.ss-dest-city {
  font-family: 'Playfair Display', serif;
  font-size: 20px;
  font-weight: 700;
  margin-bottom: 4px;
}
.ss-dest-price {
  font-size: 13px;
  color: var(--gold);
  font-weight: 600;
}

/* ============================================================
   HOW IT WORKS
============================================================ */
.ss-how { background: var(--navy); padding-top: 60px; padding-bottom: 80px; }
.ss-how-header { text-align: center; margin-bottom: 64px; }
.ss-how-header .ss-section-title { max-width: 100%; }
.ss-steps {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 32px;
  position: relative;
}
.ss-steps::before {
  content: '';
  position: absolute;
  top: 28px;
  left: calc(12.5% + 28px);
  right: calc(12.5% + 28px);
  height: 1px;
  background: linear-gradient(to right, var(--gold), rgba(201,168,76,0.2));
  z-index: 0;
}
.ss-step {
  text-align: center;
  position: relative;
  z-index: 1;
}
.ss-step-num {
  width: 56px;
  height: 56px;
  background: linear-gradient(135deg, var(--gold), #b8922e);
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-family: 'Playfair Display', serif;
  font-size: 22px;
  font-weight: 700;
  color: #0a0e1a;
  margin: 0 auto 20px;
  box-shadow: 0 4px 20px rgba(201,168,76,0.35);
}
.ss-step-title {
  font-family: 'Playfair Display', serif;
  font-size: 18px;
  font-weight: 600;
  margin-bottom: 10px;
}
.ss-step-desc {
  font-size: 14px;
  color: rgba(255,255,255,0.55);
  line-height: 1.7;
}

/* ============================================================
   FOOTER
============================================================ */
.ss-footer {
  background: #060810;
  border-top: 1px solid rgba(255,255,255,0.07);
  padding: 60px 60px 36px;
  position: relative;
  z-index: 1;
}
.ss-footer-top {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  margin-bottom: 48px;
  flex-wrap: wrap;
  gap: 32px;
}
.ss-footer-logo {
  font-family: 'Playfair Display', serif;
  font-size: 28px;
  font-weight: 700;
  color: #fff;
}
.ss-footer-logo span { color: var(--gold); }
.ss-footer-tagline {
  font-size: 14px;
  color: rgba(255,255,255,0.45);
  margin-top: 8px;
  max-width: 260px;
  line-height: 1.6;
}
.ss-footer-links {
  display: flex;
  gap: 48px;
  flex-wrap: wrap;
}
.ss-footer-col h4 {
  font-size: 12px;
  font-weight: 700;
  letter-spacing: 2px;
  text-transform: uppercase;
  color: var(--gold);
  margin-bottom: 16px;
}
.ss-footer-col a {
  display: block;
  font-size: 14px;
  color: rgba(255,255,255,0.5);
  margin-bottom: 10px;
  transition: color 0.2s;
}
.ss-footer-col a:hover { color: #fff; }
.ss-footer-bottom {
  border-top: 1px solid rgba(255,255,255,0.07);
  padding-top: 28px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  flex-wrap: wrap;
  gap: 12px;
}
.ss-footer-copy {
  font-size: 13px;
  color: rgba(255,255,255,0.35);
}
.ss-footer-badges {
  display: flex;
  gap: 12px;
}
.ss-badge {
  background: var(--glass);
  border: 1px solid var(--glass-border);
  padding: 5px 12px;
  border-radius: 6px;
  font-size: 12px;
  color: rgba(255,255,255,0.5);
}

/* ============================================================
   SCROLL REVEAL
============================================================ */
.reveal {
  opacity: 0;
  transform: translateY(40px);
  transition: opacity 0.7s ease, transform 0.7s ease;
}
.reveal.visible {
  opacity: 1;
  transform: translateY(0);
}
.reveal-delay-1 { transition-delay: 0.1s; }
.reveal-delay-2 { transition-delay: 0.2s; }
.reveal-delay-3 { transition-delay: 0.3s; }
.reveal-delay-4 { transition-delay: 0.4s; }

/* ============================================================
   RESPONSIVE
============================================================ */
@media (max-width: 1024px) {
  .ss-nav { padding: 0 30px; }
  .ss-nav-links { display: none; }
  .ss-section { padding: 70px 30px; }
  .ss-stats { padding: 30px; grid-template-columns: repeat(2,1fr); }
  .ss-features-grid { grid-template-columns: repeat(2,1fr); }
  .ss-dest-grid { grid-template-columns: repeat(2,1fr); }
  .ss-steps { grid-template-columns: repeat(2,1fr); }
  .ss-steps::before { display: none; }
  .ss-footer { padding: 40px 30px 24px; }
}
@media (max-width: 768px) {
  .ss-search-row { grid-template-columns: 1fr; }
  .ss-swap-btn { display: none; }
  .ss-search-btn { margin-top: 0; width: 100%; }
  .ss-hero-content { padding: 100px 20px 60px; }
  .ss-features-grid { grid-template-columns: 1fr; }
  .ss-dest-grid { grid-template-columns: 1fr 1fr; }
  .ss-steps { grid-template-columns: 1fr 1fr; }
  .ss-stats { grid-template-columns: 1fr 1fr; }
  .ss-footer-links { gap: 24px; }
}
</style>
</head>
<body>

<!-- ============================================================
     NAVBAR
============================================================ -->
<?php
if(session_status() === PHP_SESSION_NONE) session_start();
$user_name = $_SESSION['user_name'] ?? null;
if(!$user_name && isset($_SESSION['user_id']) && isset($conn)){
    $u_id = intval($_SESSION['user_id']);
    $u_q = $conn->query("SELECT name FROM users WHERE id = $u_id");
    if($u_q && $u_q->num_rows > 0){
        $row = $u_q->fetch_assoc();
        $user_name = $row['name'];
        $_SESSION['user_name'] = $user_name;
    }
}
$current_page = basename($_SERVER['PHP_SELF']);
$redirect_url = "login.html?redirect=" . urlencode($current_page);
?>

<nav class="ss-nav" id="ssNav">
  <a href="index.php" class="ss-nav-logo">Sky<span>Sync</span> ✈️</a>

  <div class="ss-nav-links">
    <a href="#features">Flights</a>
    <a href="#destinations">Destinations</a>
    <a href="#how-it-works">How It Works</a>
  </div>

  <div class="ss-nav-right">
    <select class="ss-currency" id="currencySelect">
      <option value="PKR">PKR (Rs)</option>
      <option value="USD">USD ($)</option>
      <option value="EUR">EUR (€)</option>
      <option value="GBP">GBP (£)</option>
      <option value="AED">AED (د.إ)</option>
    </select>

    <?php if(isset($_SESSION['user_id'])): ?>
      <div class="ss-user-pill">
        <span>👤 <?php echo htmlspecialchars($user_name ?? 'User'); ?></span>
        <a href="user_dashboard.php" class="ss-dash-btn">Dashboard</a>
        <a href="../backend/logout.php" class="ss-logout-btn">Logout</a>
      </div>
    <?php else: ?>
      <a href="<?php echo $redirect_url; ?>" class="ss-login-btn">🔑 Login</a>
    <?php endif; ?>
  </div>
</nav>

<!-- ============================================================
     HERO
============================================================ -->
<section class="ss-hero">
  <div class="ss-hero-overlay"></div>
  <div class="ss-hero-content">

    <div class="ss-eyebrow">✈️ &nbsp; Pakistan's Premier Flight Booking Platform</div>

    <h1 class="ss-hero-h1">
      Your Next Adventure<br>Starts with <span class="gold-word">SkySync</span>
    </h1>

    <p class="ss-hero-sub">
      Compare hundreds of flights in seconds. Book smarter, travel better — with real-time prices and zero hidden fees.
    </p>

    <?php if(!isset($_SESSION['user_id'])): ?>
    <!-- Role selection cards -->
    <div class="ss-role-cards">
      <a href="login.html?redirect=index.php" class="ss-role-card customer">
        👤 &nbsp; Continue as Customer
      </a>
      <a href="admin_login.php" class="ss-role-card admin">
        🛡️ &nbsp; Continue as Admin
      </a>
    </div>
    <?php endif; ?>

    <!-- Flight search widget -->
    <div class="ss-search-widget">
      <div class="ss-trip-tabs" id="tripTabs">
        <div class="ss-trip-tab active" data-mode="oneway">One Way</div>
        <div class="ss-trip-tab" data-mode="roundtrip">Round Trip</div>
      </div>

      <?php if(isset($_SESSION['user_id'])): ?>
      <form id="searchForm">
        <div class="ss-search-row">

          <!-- FROM -->
          <div class="ss-field">
            <div class="ss-field-label">From</div>
            <span class="ss-field-icon">📍</span>
            <input type="text" id="fromInput" placeholder="City or airport" autocomplete="off">
            <input type="hidden" id="from">
            <ul class="ss-dropdown" id="fromList"></ul>
          </div>

          <!-- SWAP -->
          <div class="ss-swap-btn" id="swapBtn">⇄</div>

          <!-- TO -->
          <div class="ss-field">
            <div class="ss-field-label">To</div>
            <span class="ss-field-icon">🛬</span>
            <input type="text" id="toInput" placeholder="City or airport" autocomplete="off">
            <input type="hidden" id="to">
            <ul class="ss-dropdown" id="toList"></ul>
          </div>

          <!-- DATE -->
          <div class="ss-field">
            <div class="ss-field-label" id="depLabel">Departure</div>
            <span class="ss-field-icon">📅</span>
            <input type="text" id="dateRange" placeholder="Departure date" readonly>
          </div>

          <!-- RETURN DATE (Round Trip only) -->
          <div class="ss-field" id="returnDateField" style="display:none;">
            <div class="ss-field-label">Return</div>
            <span class="ss-field-icon">📅</span>
            <input type="text" id="returnDate" placeholder="Return date" readonly>
          </div>

          <!-- PASSENGERS -->
          <!-- SEARCH BTN -->
          <button type="submit" class="ss-search-btn">Search Flights</button>

        </div>
      </form>
      <?php else: ?>
      <div style="text-align:center; padding: 20px 0 8px;">
        <p style="color:rgba(255,255,255,0.55); font-size:15px; margin-bottom:18px;">
          Please log in to search and book flights.
        </p>
        <a href="login.html?redirect=index.php" class="ss-search-btn" style="display:inline-block; text-decoration:none;">
          Login to Search Flights
        </a>
      </div>
      <?php endif; ?>
    </div>

  </div>
</section>

<!-- ============================================================
     STATS BAR
============================================================ -->
<div class="ss-stats reveal">
  <div class="ss-stat">
    <div class="ss-stat-num" data-target="250000">0</div>
    <div class="ss-stat-label">Flights Booked</div>
  </div>
  <div class="ss-stat">
    <div class="ss-stat-num" data-target="180">0</div>
    <div class="ss-stat-label">Destinations Worldwide</div>
  </div>
  <div class="ss-stat">
    <div class="ss-stat-num" data-target="45">0</div>
    <div class="ss-stat-label">Airline Partners</div>
  </div>
  <div class="ss-stat" style="border-right:none;">
    <div class="ss-stat-num" id="ratingNum">4.9★</div>
    <div class="ss-stat-label">Customer Rating</div>
  </div>
</div>

<!-- ============================================================
     FEATURES
============================================================ -->
<section class="ss-section ss-features" id="features">
  <div class="ss-features-header reveal">
    <div>
      <div class="ss-section-label">Why SkySync</div>
      <h2 class="ss-section-title">Everything You Need for a <span class="gold-word">Perfect</span> Journey</h2>
    </div>
    <p class="ss-features-sub">
      From search to boarding pass — we've built every feature with the modern traveller in mind.
    </p>
  </div>

  <div class="ss-features-grid">
    <div class="ss-feat-card reveal reveal-delay-1">
      <span class="ss-feat-icon">⚡</span>
      <div class="ss-feat-title">Instant Search</div>
      <p class="ss-feat-desc">Real-time flight availability across all major airlines. Results in under a second.</p>
    </div>
    <div class="ss-feat-card reveal reveal-delay-2">
      <span class="ss-feat-icon">💰</span>
      <div class="ss-feat-title">Best Price Guarantee</div>
      <p class="ss-feat-desc">We compare hundreds of fares so you always fly at the lowest possible price.</p>
    </div>
    <div class="ss-feat-card reveal reveal-delay-3">
      <span class="ss-feat-icon">🛡️</span>
      <div class="ss-feat-title">Secure Booking</div>
      <p class="ss-feat-desc">Bank-grade encryption on every transaction. Your data and payments are always safe.</p>
    </div>
    <div class="ss-feat-card reveal reveal-delay-1">
      <span class="ss-feat-icon">🎫</span>
      <div class="ss-feat-title">E-Tickets Instantly</div>
      <p class="ss-feat-desc">Receive your boarding pass and e-ticket the moment your booking is confirmed.</p>
    </div>
    <div class="ss-feat-card reveal reveal-delay-2">
      <span class="ss-feat-icon">🧳</span>
      <div class="ss-feat-title">Flexible Baggage</div>
      <p class="ss-feat-desc">Choose your baggage allowance at booking — no surprises at the airport.</p>
    </div>
    <div class="ss-feat-card reveal reveal-delay-3">
      <span class="ss-feat-icon">📱</span>
      <div class="ss-feat-title">Manage Anywhere</div>
      <p class="ss-feat-desc">View, modify, or cancel your bookings from any device, any time.</p>
    </div>
  </div>
</section>

<!-- ============================================================
     POPULAR DESTINATIONS
============================================================ -->
<section class="ss-section ss-destinations" id="destinations">
  <div class="ss-dest-header reveal">
    <div>
      <div class="ss-section-label">Popular Routes</div>
      <h2 class="ss-section-title">Top <span class="gold-word">Destinations</span> This Season</h2>
    </div>
  </div>

  <div class="ss-dest-grid">
    <div class="ss-dest-card reveal reveal-delay-1">
      <img src="https://images.pexels.com/photos/3243028/pexels-photo-3243028.jpeg?auto=compress&cs=tinysrgb&w=600&h=800&fit=crop" alt="Dubai" loading="lazy">
      <div class="ss-dest-overlay"></div>
      <div class="ss-dest-info">
        <div class="ss-dest-city">Dubai, UAE</div>
        <div class="ss-dest-price" data-dest="DXB">Loading...</div>
      </div>
    </div>
    <div class="ss-dest-card reveal reveal-delay-2">
      <img src="https://images.pexels.com/photos/18200491/pexels-photo-18200491.jpeg?auto=compress&cs=tinysrgb&w=600&h=800&fit=crop" alt="Istanbul" loading="lazy">
      <div class="ss-dest-overlay"></div>
      <div class="ss-dest-info">
        <div class="ss-dest-city">Istanbul, Turkey</div>
        <div class="ss-dest-price" data-dest="IST">Loading...</div>
      </div>
    </div>
    <div class="ss-dest-card reveal reveal-delay-3">
      <img src="https://images.pexels.com/photos/6782565/pexels-photo-6782565.jpeg?auto=compress&cs=tinysrgb&w=600&h=800&fit=crop" alt="Doha" loading="lazy">
      <div class="ss-dest-overlay"></div>
      <div class="ss-dest-info">
        <div class="ss-dest-city">Doha, Qatar</div>
        <div class="ss-dest-price" data-dest="DOH">Loading...</div>
      </div>
    </div>
    <div class="ss-dest-card reveal reveal-delay-4">
      <img src="https://images.pexels.com/photos/8548121/pexels-photo-8548121.jpeg?auto=compress&cs=tinysrgb&w=600&h=800&fit=crop" alt="New York" loading="lazy">
      <div class="ss-dest-overlay"></div>
      <div class="ss-dest-info">
        <div class="ss-dest-city">New York, USA</div>
        <div class="ss-dest-price" data-dest="JFK">Loading...</div>
      </div>
    </div>
  </div>
</section>

<!-- ============================================================
     HOW IT WORKS
============================================================ -->
<section class="ss-section ss-how" id="how-it-works">
  <div class="ss-how-header">
    <div class="ss-section-label" style="text-align:center;">Simple Process</div>
    <h2 class="ss-section-title" style="margin:0 auto;">Book Your Flight in <span class="gold-word">4 Easy Steps</span></h2>
  </div>

  <div class="ss-steps">
    <div class="ss-step">
      <div class="ss-step-num">1</div>
      <div class="ss-step-title">Search Flights</div>
      <p class="ss-step-desc">Enter your origin, destination, and travel dates to see all available options.</p>
    </div>
    <div class="ss-step">
      <div class="ss-step-num">2</div>
      <div class="ss-step-title">Choose Your Flight</div>
      <p class="ss-step-desc">Compare prices, timings, and airlines. Pick the one that suits you best.</p>
    </div>
    <div class="ss-step">
      <div class="ss-step-num">3</div>
      <div class="ss-step-title">Select Your Seat</div>
      <p class="ss-step-desc">Pick your preferred seat from the interactive seat map before checkout.</p>
    </div>
    <div class="ss-step">
      <div class="ss-step-num">4</div>
      <div class="ss-step-title">Confirm & Fly</div>
      <p class="ss-step-desc">Complete payment and receive your e-ticket instantly. You're ready to go!</p>
    </div>
  </div>
</section>

<!-- ============================================================
     FOOTER
============================================================ -->
<footer class="ss-footer" id="footer">
  <div class="ss-footer-top">
    <div>
      <div class="ss-footer-logo">Sky<span>Sync</span> ✈️</div>
      <p class="ss-footer-tagline">Pakistan's most trusted flight booking platform. Fly smarter, every time.</p>
    </div>
    <div class="ss-footer-links">
      <div class="ss-footer-col">
        <h4>Navigate</h4>
        <a href="#features">Flights</a>
        <a href="#destinations">Destinations</a>
        <a href="#how-it-works">How It Works</a>
      </div>
      <div class="ss-footer-col">
        <h4>Account</h4>
        <a href="login.html">Login</a>
        <a href="login.html">Sign Up</a>
        <a href="my_bookings.php">My Bookings</a>
      </div>
    </div>
  </div>
  <div class="ss-footer-bottom">
    <span class="ss-footer-copy">© 2026 SkySync. All rights reserved.</span>
    <div class="ss-footer-badges">
      <span class="ss-badge">🔒 SSL Secured</span>
      <span class="ss-badge">✈️ IATA Certified</span>
    </div>
  </div>
</footer>

<!-- ============================================================
     SCRIPTS
============================================================ -->
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="../assets/js/currency.js"></script>

<script>
// ── Destination prices from DB ────────────────────────────────
fetch('../backend/dest_prices.php')
  .then(r => r.json())
  .then(data => {
    data.forEach(dest => {
      const el = document.querySelector(`.ss-dest-price[data-dest="${dest.dest_code}"]`);
      if (el) {
        const price = parseInt(dest.min_price).toLocaleString('en-PK');
        el.textContent = `From Rs ${price}`;
      }
    });
  })
  .catch(() => {
    document.querySelectorAll('.ss-dest-price[data-dest]').forEach(el => {
      el.textContent = 'Check prices';
    });
  });

const nav = document.getElementById('ssNav');
window.addEventListener('scroll', () => {
  nav.classList.toggle('scrolled', window.scrollY > 40);
});

// ── Trip tabs ─────────────────────────────────────────────────
let currentMode = 'oneway';
document.querySelectorAll('.ss-trip-tab').forEach(tab => {
  tab.addEventListener('click', function() {
    document.querySelectorAll('.ss-trip-tab').forEach(t => t.classList.remove('active'));
    this.classList.add('active');
    currentMode = this.dataset.mode;
    const returnField = document.getElementById('returnDateField');
    if(returnField) {
      returnField.style.display = currentMode === 'roundtrip' ? 'flex' : 'none';
    }
  });
});

// ── Scroll reveal ─────────────────────────────────────────────
const revealEls = document.querySelectorAll('.reveal');
const revealObserver = new IntersectionObserver((entries) => {
  entries.forEach(e => {
    if(e.isIntersecting) {
      e.target.classList.add('visible');
      revealObserver.unobserve(e.target);
    }
  });
}, { threshold: 0.12 });
revealEls.forEach(el => revealObserver.observe(el));

// ── Counter animation ─────────────────────────────────────────
function animateCounter(el, target, suffix) {
  let start = 0;
  const duration = 1800;
  const step = target / (duration / 16);
  const timer = setInterval(() => {
    start += step;
    if(start >= target) { start = target; clearInterval(timer); }
    el.textContent = (suffix === 'k')
      ? Math.floor(start / 1000).toLocaleString() + 'k+'
      : Math.floor(start) + '+';
  }, 16);
}
const statsObserver = new IntersectionObserver((entries) => {
  entries.forEach(e => {
    if(e.isIntersecting) {
      document.querySelectorAll('[data-target]').forEach(el => {
        const t = parseInt(el.dataset.target);
        animateCounter(el, t, t >= 1000 ? 'k' : '');
      });
      statsObserver.disconnect();
    }
  });
}, { threshold: 0.3 });
const statsBar = document.querySelector('.ss-stats');
if(statsBar) statsObserver.observe(statsBar);

// ── Airport autocomplete ──────────────────────────────────────
<?php if(isset($_SESSION['user_id'])): ?>
let airports = [];
fetch("../backend/airports.php")
  .then(r => r.json())
  .then(d => { airports = d; })
  .catch(() => {});

function setupAC(inputEl, hiddenEl, listEl) {
  function render(list) {
    listEl.innerHTML = '';
    list.forEach(a => {
      const li = document.createElement('li');
      li.innerHTML = `
        <span class="dd-icon">✈️</span>
        <div>
          <div class="dd-name">${a.name} (${a.code})</div>
          <div class="dd-sub">${a.city || ''}, ${a.country || ''}</div>
        </div>`;
      li.addEventListener('click', () => {
        inputEl.value = `${a.name} (${a.code})`;
        hiddenEl.value = a.id;
        listEl.style.display = 'none';
      });
      listEl.appendChild(li);
    });
    listEl.style.display = list.length ? 'block' : 'none';
  }

  inputEl.addEventListener('input', function() {
    hiddenEl.value = '';
    const v = this.value.toLowerCase();
    if(!v) { listEl.style.display = 'none'; return; }
    render(airports.filter(a =>
      a.name.toLowerCase().includes(v) ||
      a.code.toLowerCase().includes(v) ||
      (a.city && a.city.toLowerCase().includes(v))
    ));
  });

  inputEl.addEventListener('click', function() {
    if(!this.value) render(airports.slice(0, 12));
  });

  document.addEventListener('click', e => {
    if(e.target !== inputEl) listEl.style.display = 'none';
  });
}

const fromInput = document.getElementById('fromInput');
const toInput   = document.getElementById('toInput');
if(fromInput) setupAC(fromInput, document.getElementById('from'), document.getElementById('fromList'));
if(toInput)   setupAC(toInput,   document.getElementById('to'),   document.getElementById('toList'));

// Swap
const swapBtn = document.getElementById('swapBtn');
if(swapBtn) {
  swapBtn.addEventListener('click', () => {
    const fi = document.getElementById('fromInput');
    const ti = document.getElementById('toInput');
    const fh = document.getElementById('from');
    const th = document.getElementById('to');
    [fi.value, ti.value] = [ti.value, fi.value];
    [fh.value, th.value] = [th.value, fh.value];
  });
}

// Flatpickr — departure (single date, One Way default)
const dateEl = document.getElementById('dateRange');
let fp = null;
if(dateEl) {
  fp = flatpickr(dateEl, {
    mode: 'single',
    minDate: 'today',
    dateFormat: 'Y-m-d',
    altInput: true,
    altFormat: 'D, M j',
  });
}

// Flatpickr — return date (Round Trip)
const returnEl = document.getElementById('returnDate');
let fpReturn = null;
if(returnEl) {
  fpReturn = flatpickr(returnEl, {
    mode: 'single',
    minDate: 'today',
    dateFormat: 'Y-m-d',
    altInput: true,
    altFormat: 'D, M j',
  });
  // Keep return date >= departure date
  dateEl?.addEventListener('change', () => {
    if(fp && fp.selectedDates[0]) {
      fpReturn.set('minDate', fp.selectedDates[0]);
    }
  });
}

// Search submit
const form = document.getElementById('searchForm');
form?.addEventListener('submit', e => {
  e.preventDefault();
  const fromVal = document.getElementById('from').value;
  const toVal   = document.getElementById('to').value;
  const depDates = fp ? fp.selectedDates : [];

  if(!fromVal || !toVal || depDates.length < 1) {
    alert('Please fill in origin, destination, and departure date.');
    return;
  }

  const dep = new Date(depDates[0].getTime() - depDates[0].getTimezoneOffset()*60000)
                .toISOString().split('T')[0];

  if(currentMode === 'roundtrip') {
    const retDates = fpReturn ? fpReturn.selectedDates : [];
    if(retDates.length < 1) {
      alert('Please select a return date.');
      return;
    }
    const ret = new Date(retDates[0].getTime() - retDates[0].getTimezoneOffset()*60000)
                  .toISOString().split('T')[0];
    window.location.href = `results.php?from=${fromVal}&to=${toVal}&date=${dep}&return_date=${ret}`;
  } else {
    // One Way — no return date passed
    window.location.href = `results.php?from=${fromVal}&to=${toVal}&date=${dep}`;
  }
});
<?php endif; ?>
</script>
</body>
</html>
