<?php

require_once "../auth/auth.php";
requireLogin();
requireAdmin();
require_once "../db/dbconnection.php";

$id = $_GET["id"] ?? null;

if ($id && is_numeric($id)) {

    $stmt = $db->prepare("SELECT stored_file_name FROM documents WHERE id = :id");
    $stmt->execute([":id" => $id]);
    $doc = $stmt->fetch();

    if ($doc && !empty($doc["stored_file_name"])) {

        $filePath = "../uploads/" . $doc["stored_file_name"];

        if (file_exists($filePath)) {
            unlink($filePath);
        }

        $stmt = $db->prepare("DELETE FROM documents WHERE id = :id");
        $stmt->execute([":id" => $id]);
    }
}

header("Location: documents.php");
exit;