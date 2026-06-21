<?php

require_once "../auth/auth.php";
requireLogin();
requireAdmin();
require_once "../db/dbconnection.php";

$id = $_GET["id"] ?? null;
$editMode = $id !== null && is_numeric($id);

$doc = null;

if ($editMode) {
    $stmt = $db->prepare("SELECT * FROM documents WHERE id = :id");
    $stmt->execute([":id" => $id]);
    $doc = $stmt->fetch();

    if (!$doc) {
        die("Document niet gevonden");
    }
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $title = $_POST["title"] ?? "";
    $description = $_POST["description"] ?? "";
    $semester = $_POST["semester"] ?? null;
    $period = $_POST["period"] ?? null;
    $category = $_POST["category"] ?? "";

    $storedName = $doc["stored_file_name"] ?? null;

    $file = $_FILES["file"] ?? null;

    // upload nieuwe file
    if ($file && !empty($file["tmp_name"])) {

        $newName = uniqid() . "_" . $file["name"];
        move_uploaded_file($file["tmp_name"], "../uploads/" . $newName);

        if ($editMode && $storedName) {
            $oldPath = "../uploads/" . $storedName;
            if (file_exists($oldPath)) {
                unlink($oldPath);
            }
        }

        $storedName = $newName;
    }

    if ($editMode) {

        $stmt = $db->prepare("
            UPDATE documents SET
                title = :title,
                description = :description,
                semester = :semester,
                period = :period,
                category = :category,
                stored_file_name = :file
            WHERE id = :id
        ");

        $stmt->execute([
            ":title" => $title,
            ":description" => $description,
            ":semester" => $semester,
            ":period" => $period,
            ":category" => $category,
            ":file" => $storedName,
            ":id" => $id
        ]);

    } else {

        $stmt = $db->prepare("
            INSERT INTO documents (
                title,
                description,
                stored_file_name,
                original_file_name,
                semester,
                period,
                category,
                uploaded_by
            ) VALUES (
                :title,
                :description,
                :file,
                :original,
                :semester,
                :period,
                :category,
                :user
            )
        ");

        $stmt->execute([
            ":title" => $title,
            ":description" => $description,
            ":file" => $storedName,
            ":original" => $file["name"] ?? "",
            ":semester" => $semester,
            ":period" => $period,
            ":category" => $category,
            ":user" => $_SESSION["user_id"] ?? null
        ]);
    }

    header("Location: documents.php");
    exit;
}