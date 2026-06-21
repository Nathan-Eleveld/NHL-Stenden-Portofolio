<?php

require_once "../auth/auth.php";
requireLogin();
requireAdmin();
require_once "../db/dbconnection.php";

$config = require __DIR__ . "/../config/config.php";

/*
|--------------------------------------------------------------------------
| CREATE DOCUMENT
|--------------------------------------------------------------------------
*/
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $title = trim($_POST["title"] ?? "");
    $description = $_POST["description"] ?? "";
    $semester = $_POST["semester"] ?? 1;
    $period = $_POST["period"] ?? 1;
    $category = $_POST["category"] ?? "";

    $file = $_FILES["file"] ?? null;

    if ($title !== "") {

        $storedName = null;

        // FILE UPLOAD
        if ($file && !empty($file["tmp_name"])) {

            $storedName = uniqid() . "_" . basename($file["name"]);
            $uploadPath = __DIR__ . "/../uploads/" . $storedName;

            if (!move_uploaded_file($file["tmp_name"], $uploadPath)) {
                die("Upload mislukt");
            }
        }

        $stmt = $db->prepare("
            INSERT INTO documents (
                title,
                description,
                stored_file_name,
                semester,
                period,
                category,
                uploaded_by
            )
            VALUES (
                :title,
                :description,
                :file,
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
            ":semester" => $semester,
            ":period" => $period,
            ":category" => $category,
            ":user" => $_SESSION["user_id"] ?? null
        ]);

        header("Location: documents.php");
        exit;
    }
}

?>

<?php include "../includes/header.php"; ?>

<div class="container">

<h2>Document toevoegen</h2>

<div class="card">

    <form method="POST" enctype="multipart/form-data">

        <label>Titel</label>
        <input type="text" name="title" required>

        <label>Beschrijving</label>
        <textarea name="description"></textarea>

        <label>Semester</label>
        <input type="number" name="semester" value="1">

        <label>Periode</label>
        <input type="number" name="period" value="1">

        <label>Categorie</label>
        <input type="text" name="category">

        <label>Bestand</label>
        <input type="file" name="file">

        <br><br>

        <button type="submit">Upload document</button>

        <a href="<?= $config['base_url'] ?>/admin/documents.php">Terug</a>

    </form>

</div>

</div>

<?php include "../includes/footer.php"; ?>