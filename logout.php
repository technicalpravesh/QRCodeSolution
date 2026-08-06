<?php
session_start();
session_destroy();

// Optional: clear cookies if you set "remember me"
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// ✅ Redirect to homepage
header("Location: /");
exit;
