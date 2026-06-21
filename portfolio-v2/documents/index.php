<?php

require_once "../auth/auth.php";
requireLogin();

require_once "../db/dbconnection.php";

$config = require __DIR__ . "/../config/config.php";

// filters
$semester = $_GET["semester"] ?? "";
$period = $_GET["period"] ?? "";
$category = $_GET["category"] ?? "";

// query
$sql = "SELECT * FROM documents WHERE 1=1";
$params = [];

if ($semester !== "") {
    $sql .= " AND semester = :semester";
    $params[":semester"] = $semester;
}

if ($period !== "") {
    $sql .= " AND period = :period";
    $params[":period"] = $period;
}

if ($category !== "") {
    $sql .= " AND category LIKE :category";
    $params[":category"] = "%$category%";
}

$sql .= " ORDER BY upload_date DESC";

$stmt = $db->prepare($sql);
$stmt->execute($params);

$documents = $stmt->fetchAll();

?>

<?php include "../includes/header.php"; ?>
<?php include "../includes/navbar.php"; ?>

<div class="container">

<div class="docs-layout">

    <!-- FILTER SIDEBAR -->
    <aside class="filter-sidebar">

        <h3>🔍 Filters</h3>

        <form method="GET">

            <label>Semester</label>
            <select name="semester">
                <option value="">All</option>
                <option value="1" <?= $semester=="1"?"selected":"" ?>>1</option>
                <option value="2" <?= $semester=="2"?"selected":"" ?>>2</option>
                <option value="3" <?= $semester=="3"?"selected":"" ?>>3</option>
                <option value="4" <?= $semester=="4"?"selected":"" ?>>4</option>
            </select>

            <label>Periode</label>
            <select name="period">
                <option value="">All</option>
                <option value="1" <?= $period=="1"?"selected":"" ?>>1</option>
                <option value="2" <?= $period=="2"?"selected":"" ?>>2</option>
                <option value="3" <?= $period=="3"?"selected":"" ?>>3</option>
                <option value="4" <?= $period=="4"?"selected":"" ?>>4</option>
            </select>

            <label>Categorie</label>
            <input type="text"
                   name="category"
                   placeholder="bijv. PHP"
                   value="<?= htmlspecialchars($category) ?>">

            <button type="submit">Filter</button>

        </form>

    </aside>

    <!-- CONTENT -->
    <main class="docs-content">

        <h2>Mijn documenten</h2>

        <div class="grid">

            <?php foreach ($documents as $doc): ?>

                <div class="doc-card">

                    <!-- TITEL = VIEW -->
                    <a class="doc-title"
                       href="../uploads/<?= urlencode($doc["stored_file_name"]) ?>"
                       target="_blank">

                        <h3>
                            <?= htmlspecialchars($doc["title"]) ?>
                        </h3>

                    </a>

                    <p>
                        <?= htmlspecialchars($doc["description"]) ?>
                    </p>

                    <div class="meta">
                        Semester <?= $doc["semester"] ?> •
                        Periode <?= $doc["period"] ?>
                    </div>

                    <!-- ACTIONS -->
                    <div class="actions">

                        <!-- VIEW -->
                        <a href="../uploads/<?= urlencode($doc["stored_file_name"]) ?>"
                           target="_blank">
                            👁 View
                        </a>

                        <!-- DOWNLOAD -->
                        <a href="../uploads/<?= urlencode($doc["stored_file_name"]) ?>"
                           download>
                            ⬇ Download
                        </a>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    </main>

</div>

</div>

<?php include "../includes/footer.php"; ?>