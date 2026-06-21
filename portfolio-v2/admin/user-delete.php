<?php

require_once "../auth/auth.php";
requireLogin();
requireAdmin();
require_once "../db/dbconnection.php";

$id = $_GET["id"] ?? null;

if ($id) {

    $stmt = $db->prepare("DELETE FROM users WHERE id = :id");
    $stmt->execute([":id" => $id]);
}

header("Location: users.php");
exit;