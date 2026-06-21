<?php

$config = require __DIR__ . "/config/config.php";
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: " . $config["base_url"] . "/login.php");
    exit;
}

if (isset($_SESSION["role"]) && $_SESSION["role"] === "admin") {
    header("Location: " . $config["base_url"] . "/admin/index.php");
    exit;
}

header("Location: " . $config["base_url"] . "/documents/index.php");
exit;