<?php

session_start();

function requireLogin()
{
    if (!isset($_SESSION["user_id"])) {
        header("Location: /portfolio-v2/login.php");
        exit;
    }
}

function requireAdmin()
{
    if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "admin") {
        header("Location: /portfolio-v2/index.php");
        exit;
    }
}