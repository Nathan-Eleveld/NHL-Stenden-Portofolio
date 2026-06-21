<?php

require_once "../auth/auth.php";
requireLogin();
requireAdmin();
require_once "../db/dbconnection.php";

$config = require __DIR__ . "/../config/config.php";

/*
|--------------------------------------------------------------------------
| CREATE CATEGORY
|--------------------------------------------------------------------------
*/
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"] ?? "");

    if ($name !== "") {

        $stmt = $db->prepare("
            INSERT INTO categories (name, created_at)
            VALUES (:name, NOW())
        ");

        $stmt->execute([
            ":name" => $name
        ]);
    }
}

/*
|--------------------------------------------------------------------------
| FETCH CATEGORIES
|--------------------------------------------------------------------------
*/
$stmt = $db->query("SELECT * FROM categories ORDER BY id DESC");
$categories = $stmt->fetchAll();

?>

<?php include "../includes/header.php"; ?>
<?php include "../includes/navbar.php"; ?>

<main class="main">

    <!-- TOPBAR -->
    <div class="topbar">
        <h1>🏷 Categories</h1>
    </div>

    <!-- CREATE CARD -->
    <div class="card">

        <h3>Nieuwe categorie</h3>

        <form method="POST">

            <input type="text"
                   name="name"
                   placeholder="Categorie naam"
                   required>

            <br>

            <button type="submit">+ Toevoegen</button>

        </form>

    </div>

    <br>

    <!-- GRID LIST -->
    <div class="grid">

        <?php foreach ($categories as $cat): ?>

            <div class="doc-card">

                <h3><?= htmlspecialchars($cat["name"]) ?></h3>

                <p>
                    ID: <?= htmlspecialchars($cat["id"]) ?>
                </p>

            </div>

        <?php endforeach; ?>

    </div>

</main>

<?php include "../includes/footer.php"; ?>