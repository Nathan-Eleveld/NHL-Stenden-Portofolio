<?php

session_start();

// session leegmaken
$_SESSION = [];

// cookie verwijderen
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

// sessie destroy
session_destroy();

// 🔥 BELANGRIJK: ga naar router
header("Location: /NHL-Stenden-Portofolio/portfolio-v2/index.php");
exit;