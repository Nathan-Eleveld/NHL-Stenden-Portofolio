<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$config = require __DIR__ . "/../config/config.php";
?>

<aside class="sidebar">

    <h2>🐼 Panda Panel</h2>

    <a href="<?= $config['base_url'] ?>/documents/index.php">Documents</a>

    <?php if (!empty($_SESSION["role"]) && $_SESSION["role"] === "admin"): ?>
        <a href="<?= $config['base_url'] ?>/admin/index.php">Admin Dashboard</a>
        <a href="<?= $config['base_url'] ?>/admin/documents.php">Documents admin view</a>
        <a href="<?= $config['base_url'] ?>/admin/users.php">Users</a>
        <a href="<?= $config['base_url'] ?>/admin/categories.php">Categories</a>
    <?php endif; ?>

    <a href="<?= $config['base_url'] ?>/logout.php">Logout</a>

</aside>