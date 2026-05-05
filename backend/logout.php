<?php
session_start();

// 🔥 REMOVE ALL SESSION DATA
$_SESSION = [];

// 🔥 DESTROY SESSION
session_destroy();

// 🔥 ALSO DELETE SESSION COOKIE (VERY IMPORTANT)
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

// ✅ REDIRECT TO LOGIN
header("Location: ../frontend/login.html");
exit;
?>