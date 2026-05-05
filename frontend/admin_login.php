<?php
session_start();

// Already logged in as admin → go to dashboard
if (isset($_SESSION['admin']) && $_SESSION['admin'] === true) {
    header("Location: admin_dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Portal – SkySync</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(rgba(0,0,0,0.65), rgba(0,0,0,0.80)),
                        url('../assets/images/plane.jpg') center/cover no-repeat;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        /* ── Back button ── */
        .back-btn {
            position: fixed;
            top: 22px;
            left: 22px;
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.2);
            color: #fff;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 14px;
            transition: .3s;
        }
        .back-btn:hover {
            background: rgba(255,255,255,0.2);
            transform: translateY(-2px);
        }

        /* ── Card ── */
        .box {
            background: rgba(255,255,255,0.12);
            backdrop-filter: blur(22px);
            -webkit-backdrop-filter: blur(22px);
            border: 1px solid rgba(255,255,255,0.25);
            padding: 40px 35px;
            border-radius: 22px;
            width: 400px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.45);
            color: #fff;
        }

        /* ── Tabs ── */
        .tabs {
            display: flex;
            margin-bottom: 28px;
            border-bottom: 1px solid rgba(255,255,255,0.2);
        }
        .tab-btn {
            flex: 1;
            background: none;
            border: none;
            color: rgba(255,255,255,0.5);
            font-size: 15px;
            font-weight: 600;
            padding: 12px 0;
            cursor: pointer;
            transition: .25s;
            border-bottom: 3px solid transparent;
            margin-bottom: -1px;
        }
        .tab-btn.active {
            color: #fff;
            border-bottom-color: #1e90ff;
        }

        /* ── Panels ── */
        .panel { display: none; }
        .panel.active { display: block; }

        h3 {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 22px;
            text-align: center;
        }

        /* ── Inputs ── */
        input {
            width: 100%;
            padding: 13px 15px;
            margin: 8px 0;
            border-radius: 10px;
            border: 1px solid rgba(255,255,255,0.2);
            background: rgba(255,255,255,0.08);
            color: #fff;
            font-size: 14px;
            outline: none;
            transition: .3s;
        }
        input::placeholder { color: rgba(255,255,255,0.55); }
        input:focus {
            border-color: rgba(255,255,255,0.55);
            background: rgba(255,255,255,0.15);
        }

        /* ── Submit button ── */
        .submit-btn {
            width: 100%;
            padding: 14px;
            margin-top: 18px;
            background: linear-gradient(135deg, #1e90ff, #0055cc);
            color: #fff;
            border: none;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: .3s;
            box-shadow: 0 5px 18px rgba(30,144,255,0.35);
        }
        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(30,144,255,0.55);
        }
        .submit-btn:disabled {
            opacity: .6;
            cursor: not-allowed;
            transform: none;
        }

        /* ── Alerts ── */
        .alert {
            padding: 11px 14px;
            border-radius: 9px;
            font-size: 13px;
            margin-bottom: 14px;
            display: none;
        }
        .alert.error {
            background: rgba(255,77,77,0.12);
            border: 1px solid rgba(255,77,77,0.35);
            color: #ff6b6b;
        }
        .alert.success {
            background: rgba(46,213,115,0.12);
            border: 1px solid rgba(46,213,115,0.35);
            color: #2ed573;
        }

        /* ── Password strength ── */
        .strength-bar {
            height: 4px;
            border-radius: 4px;
            margin: 4px 0 8px;
            background: rgba(255,255,255,0.1);
            overflow: hidden;
        }
        .strength-fill {
            height: 100%;
            width: 0;
            border-radius: 4px;
            transition: width .3s, background .3s;
        }
        .strength-label {
            font-size: 11px;
            color: rgba(255,255,255,0.5);
            margin-bottom: 6px;
        }
    </style>
</head>
<body>

<a href="index.php" class="back-btn">⬅ Back to Home</a>

<div class="box">

    <!-- Tabs -->
    <div class="tabs">
        <button class="tab-btn active" onclick="switchTab('login', this)">🔐 Login</button>
        <button class="tab-btn"        onclick="switchTab('signup', this)">📝 Sign Up</button>
    </div>

    <!-- ══════════ LOGIN PANEL ══════════ -->
    <div id="panel-login" class="panel active">
        <h3>Admin Login</h3>

        <div id="login-alert" class="alert error"></div>

        <form id="login-form" onsubmit="handleLogin(event)">
            <input type="email"    id="login-email"    placeholder="Admin Email"    required autocomplete="email">
            <input type="password" id="login-password" placeholder="Password"       required autocomplete="current-password">
            <button type="submit" class="submit-btn" id="login-btn">Login</button>
        </form>
    </div>

    <!-- ══════════ SIGNUP PANEL ══════════ -->
    <div id="panel-signup" class="panel">
        <h3>Create Admin Account</h3>

        <div id="signup-alert" class="alert"></div>

        <form id="signup-form" onsubmit="handleSignup(event)">
            <input type="text"     id="signup-name"     placeholder="Full Name"      required autocomplete="name">
            <input type="email"    id="signup-email"    placeholder="Admin Email"    required autocomplete="email">
            <input type="password" id="signup-password" placeholder="Password (min 6 chars)" required
                   oninput="checkStrength(this.value)" autocomplete="new-password">
            <div class="strength-bar"><div class="strength-fill" id="strength-fill"></div></div>
            <div class="strength-label" id="strength-label"></div>
            <input type="password" id="signup-confirm"  placeholder="Confirm Password" required autocomplete="new-password">
            <button type="submit" class="submit-btn" id="signup-btn">Create Account</button>
        </form>
    </div>

</div>

<script>
/* ── Tab switching ── */
function switchTab(tab, btn) {
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    document.querySelectorAll('.panel').forEach(p => p.classList.remove('active'));
    btn.classList.add('active');
    document.getElementById('panel-' + tab).classList.add('active');
    // clear alerts
    document.querySelectorAll('.alert').forEach(a => { a.style.display='none'; a.textContent=''; });
}

/* ── Show alert ── */
function showAlert(id, msg, type) {
    const el = document.getElementById(id);
    el.className = 'alert ' + type;
    el.textContent = msg;
    el.style.display = 'block';
}

/* ── Login ── */
async function handleLogin(e) {
    e.preventDefault();
    const btn = document.getElementById('login-btn');

    const emailEl = document.getElementById('login-email');
    if (!validateEmail(emailEl.value)) {
        showAlert('login-alert', '❌ Enter a valid email  e.g. admin@skysync.com', 'error');
        setFieldError(emailEl, '');
        return;
    } else { setFieldOk(emailEl); }

    btn.disabled = true;
    btn.textContent = 'Logging in…';

    const email    = emailEl.value.trim();
    const password = document.getElementById('login-password').value;

    try {
        const res  = await fetch('../backend/admin_login_db.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ email, password })
        });
        const data = await res.json();

        if (data.success) {
            showAlert('login-alert', '✅ Login successful! Redirecting…', 'success');
            setTimeout(() => window.location.href = 'admin_dashboard.php', 800);
        } else {
            showAlert('login-alert', '❌ ' + (data.message || 'Login failed.'), 'error');
            btn.disabled = false;
            btn.textContent = 'Login';
        }
    } catch (err) {
        showAlert('login-alert', '❌ Server error. Please try again.', 'error');
        btn.disabled = false;
        btn.textContent = 'Login';
    }
}

/* ── Signup ── */
async function handleSignup(e) {
    e.preventDefault();
    const btn = document.getElementById('signup-btn');

    const name     = document.getElementById('signup-name').value.trim();
    const emailEl  = document.getElementById('signup-email');
    const password = document.getElementById('signup-password').value;
    const confirm  = document.getElementById('signup-confirm').value;

    if (!validateEmail(emailEl.value)) {
        showAlert('signup-alert', '❌ Enter a valid email  e.g. admin@skysync.com', 'error');
        setFieldError(emailEl, '');
        return;
    } else { setFieldOk(emailEl); }

    const email = emailEl.value.trim();

    if (password !== confirm) {
        showAlert('signup-alert', '❌ Passwords do not match.', 'error');
        return;
    }
    if (password.length < 6) {
        showAlert('signup-alert', '❌ Password must be at least 6 characters.', 'error');
        return;
    }

    btn.disabled = true;
    btn.textContent = 'Creating account…';

    try {
        const res  = await fetch('../backend/admin_signup.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ name, email, password })
        });
        const data = await res.json();

        if (data.success) {
            showAlert('signup-alert', '✅ Account created! You can now log in.', 'success');
            document.getElementById('signup-form').reset();
            document.getElementById('strength-fill').style.width = '0';
            document.getElementById('strength-label').textContent = '';
            setTimeout(() => {
                document.querySelector('.tab-btn').click(); // switch to login tab
            }, 1500);
        } else {
            showAlert('signup-alert', '❌ ' + (data.message || 'Signup failed.'), 'error');
        }
    } catch (err) {
        showAlert('signup-alert', '❌ Server error. Please try again.', 'error');
    }

    btn.disabled = false;
    btn.textContent = 'Create Account';
}

/* ── Password strength ── */
function checkStrength(val) {
    const fill  = document.getElementById('strength-fill');
    const label = document.getElementById('strength-label');
    let score = 0;
    if (val.length >= 6)  score++;
    if (val.length >= 10) score++;
    if (/[A-Z]/.test(val)) score++;
    if (/[0-9]/.test(val)) score++;
    if (/[^A-Za-z0-9]/.test(val)) score++;

    const levels = [
        { pct: '0%',   color: 'transparent', text: '' },
        { pct: '25%',  color: '#e74c3c',     text: 'Weak' },
        { pct: '50%',  color: '#e67e22',     text: 'Fair' },
        { pct: '75%',  color: '#f1c40f',     text: 'Good' },
        { pct: '90%',  color: '#2ecc71',     text: 'Strong' },
        { pct: '100%', color: '#27ae60',     text: 'Very Strong' },
    ];
    const lvl = levels[Math.min(score, 5)];
    fill.style.width      = lvl.pct;
    fill.style.background = lvl.color;
    label.textContent     = lvl.text;
    label.style.color     = lvl.color;
}
</script>

<script src="../assets/js/validation.js"></script>

</body>
</html>
