<?php

require_once "../auth/auth.php";
requireLogin();
requireAdmin();

require_once "../db/dbconnection.php";

$config = require __DIR__ . "/../config/config.php";

/*
|--------------------------------------------------------------------------
| GET DOCUMENT
|--------------------------------------------------------------------------
*/
$id = $_GET["id"] ?? null;

if (!$id || !is_numeric($id)) {
    die("Ongeldig ID");
}

$stmt = $db->prepare("SELECT * FROM documents WHERE id = :id");
$stmt->execute([":id" => $id]);
$doc = $stmt->fetch();

if (!$doc) {
    die("Document niet gevonden");
}

/*
|--------------------------------------------------------------------------
| CATEGORIES
|--------------------------------------------------------------------------
*/
$catStmt = $db->query("
    SELECT *
    FROM categories
    ORDER BY name ASC
");

$categories = $catStmt->fetchAll();

/*
|--------------------------------------------------------------------------
| UPDATE DOCUMENT
|--------------------------------------------------------------------------
*/
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $title = trim($_POST["title"] ?? "");
    $description = $_POST["description"] ?? "";

    $year = $_POST["year"] ?? 1;
    $semester = $_POST["semester"] ?? 1;
    $period = $_POST["period"] ?? 1;

    $category = $_POST["category"] ?? "";

    $file = $_FILES["file"] ?? null;

    $storedName = $doc["stored_file_name"];
    $originalName = $doc["original_file_name"];

    /*
    |--------------------------------------
    | FILE REPLACE
    |--------------------------------------
    */
    if ($file && !empty($file["tmp_name"])) {

        $originalName = $file["name"];

        $storedName = uniqid() . "_" . basename($file["name"]);
        $uploadPath = __DIR__ . "/../uploads/" . $storedName;

        if (!move_uploaded_file($file["tmp_name"], $uploadPath)) {
            die("Upload mislukt");
        }

        // oude file verwijderen
        if (!empty($doc["stored_file_name"])) {
            $oldPath = __DIR__ . "/../uploads/" . $doc["stored_file_name"];

            if (file_exists($oldPath)) {
                unlink($oldPath);
            }
        }
    }

    $stmt = $db->prepare("
        UPDATE documents SET
            title = :title,
            description = :description,
            original_file_name = :original_file_name,
            stored_file_name = :stored_file_name,
            year = :year,
            semester = :semester,
            period = :period,
            category = :category
        WHERE id = :id
    ");

    $stmt->execute([
        ":title" => $title,
        ":description" => $description,
        ":original_file_name" => $originalName,
        ":stored_file_name" => $storedName,
        ":year" => $year,
        ":semester" => $semester,
        ":period" => $period,
        ":category" => $category,
        ":id" => $id
    ]);

    header("Location: documents.php");
    exit;
}

?>

<?php include "../includes/header.php"; ?>

<main class="main">

    <div class="topbar">
        <h1>✏ Document bewerken</h1>
    </div>

    <div class="card">

        <form method="POST" enctype="multipart/form-data">

            <label>Titel</label>
            <input type="text" name="title"
                   value="<?= htmlspecialchars($doc["title"]) ?>"
                   required>

            <label>Beschrijving</label>
            <textarea name="description" rows="4"><?= htmlspecialchars($doc["description"]) ?></textarea>

            <label>Jaar</label>
            <select name="year">
                <?php for ($i = 1; $i <= 4; $i++): ?>
                    <option value="<?= $i ?>"
                        <?= ($doc["year"] == $i) ? "selected" : "" ?>>
                        Jaar <?= $i ?>
                    </option>
                <?php endfor; ?>
            </select>

            <label>Semester</label>
            <select name="semester">
                <option value="1" <?= ($doc["semester"] == 1) ? "selected" : "" ?>>Semester 1</option>
                <option value="2" <?= ($doc["semester"] == 2) ? "selected" : "" ?>>Semester 2</option>
            </select>

            <label>Periode</label>
            <select name="period">
                <?php for ($i = 1; $i <= 4; $i++): ?>
                    <option value="<?= $i ?>"
                        <?= ($doc["period"] == $i) ? "selected" : "" ?>>
                        Periode <?= $i ?>
                    </option>
                <?php endfor; ?>
            </select>

            <label>Categorie</label>
            <select name="category">
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= htmlspecialchars($cat["name"]) ?>"
                        <?= ($doc["category"] == $cat["name"]) ? "selected" : "" ?>>
                        <?= htmlspecialchars($cat["name"]) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label>Huidig bestand</label>
            <p>
                <?= htmlspecialchars($doc["original_file_name"] ?? $doc["stored_file_name"]) ?>
            </p>

            <label>Nieuw bestand (optioneel)</label>
            <input type="file" name="file">

            <br><br>

            <button type="submit">Opslaan</button>

            <a href="<?= $config['base_url'] ?>/admin/documents.php">
                Terug
            </a>

        </form>

    </div>

</main>

<?php include "../includes/footer.php"; ?>