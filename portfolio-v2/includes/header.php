<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$config = require __DIR__ . "/../config/config.php";
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Portfolio System</title>
    <link rel="stylesheet" href="<?= $config['base_url'] ?>/css/style.css">
</head>
<body>

<div class="app">