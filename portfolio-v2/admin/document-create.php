<?php

require_once "../auth/auth.php";
requireLogin();
requireAdmin();

require_once "../db/dbconnection.php";

$config = require __DIR__ . "/../config/config.php";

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
| CREATE DOCUMENT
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

    if ($title !== "") {

        $storedName = null;
        $originalFileName = null;

        if ($file && !empty($file["tmp_name"])) {

            $originalFileName = $file["name"];

            $storedName =
                uniqid() .
                "_" .
                basename($file["name"]);

            $uploadPath =
                __DIR__ .
                "/../uploads/" .
                $storedName;

            if (
                !move_uploaded_file(
                    $file["tmp_name"],
                    $uploadPath
                )
            ) {
                die("Upload mislukt");
            }
        }

        $stmt = $db->prepare("
            INSERT INTO documents
            (
                title,
                description,
                original_file_name,
                stored_file_name,
                year,
                semester,
                period,
                category,
                uploaded_by
            )
            VALUES
            (
                :title,
                :description,
                :original_file_name,
                :stored_file_name,
                :year,
                :semester,
                :period,
                :category,
                :user
            )
        ");

        $stmt->execute([
            ":title" => $title,
            ":description" => $description,
            ":original_file_name" => $originalFileName,
            ":stored_file_name" => $storedName,
            ":year" => $year,
            ":semester" => $semester,
            ":period" => $period,
            ":category" => $category,
            ":user" => $_SESSION["user_id"]
        ]);

        header(
            "Location: " .
            $config["base_url"] .
            "/admin/documents.php"
        );
        exit;
    }
}

?>

<?php include "../includes/header.php"; ?>

<main class="main">

    <div class="topbar">
        <h1>📄 Document toevoegen</h1>
    </div>

    <div class="card">

        <form method="POST" enctype="multipart/form-data">

            <label>Titel</label>
            <input
                type="text"
                name="title"
                required
            >

            <label>Beschrijving</label>
            <textarea
                name="description"
                rows="4"
            ></textarea>

            <label>Jaar</label>
            <select name="year">
                <option value="1">Jaar 1</option>
                <option value="2">Jaar 2</option>
                <option value="3">Jaar 3</option>
                <option value="4">Jaar 4</option>
            </select>

            <label>Semester</label>
            <select name="semester">
                <option value="1">Semester 1</option>
                <option value="2">Semester 2</option>
            </select>

            <label>Periode</label>
            <select name="period">
                <option value="1">Periode 1</option>
                <option value="2">Periode 2</option>
                <option value="3">Periode 3</option>
                <option value="4">Periode 4</option>
            </select>

            <label>Categorie</label>
            <select name="category" required>

                <option value="">
                    Selecteer categorie
                </option>

                <?php foreach ($categories as $cat): ?>

                    <option value="<?= htmlspecialchars($cat["name"]) ?>">
                        <?= htmlspecialchars($cat["name"]) ?>
                    </option>

                <?php endforeach; ?>

            </select>

            <label>Bestand</label>
            <input
                type="file"
                name="file"
                required
            >

            <br><br>

            <button type="submit">
                Upload document
            </button>

            <a href="<?= $config['base_url'] ?>/admin/documents.php">
                Terug
            </a>

        </form>

    </div>

</main>

<?php include "../includes/footer.php"; ?>