<?php

require_once "../auth/auth.php";
requireLogin();

require_once "../db/dbconnection.php";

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

$config = require __DIR__ . "/../config/config.php";

?>

<?php include "../includes/header.php"; ?>
<?php include "../includes/navbar.php"; ?>

<main class="main">

    <!-- TITLE -->
    <div class="topbar">
        <h1>📄 Documents</h1>
    </div>

    <!-- FILTER BAR -->
    <div class="filters">

        <form method="GET">

            <select name="semester">
                <option value="">All semesters</option>
                <option value="1" <?= $semester=="1"?"selected":"" ?>>Semester 1</option>
                <option value="2" <?= $semester=="2"?"selected":"" ?>>Semester 2</option>
                <option value="3" <?= $semester=="3"?"selected":"" ?>>Semester 3</option>
                <option value="4" <?= $semester=="4"?"selected":"" ?>>Semester 4</option>
            </select>

            <select name="period">
                <option value="">All periods</option>
                <option value="1" <?= $period=="1"?"selected":"" ?>>Period 1</option>
                <option value="2" <?= $period=="2"?"selected":"" ?>>Period 2</option>
                <option value="3" <?= $period=="3"?"selected":"" ?>>Period 3</option>
                <option value="4" <?= $period=="4"?"selected":"" ?>>Period 4</option>
            </select>

            <input type="text"
                   name="category"
                   placeholder="Search category..."
                   value="<?= htmlspecialchars($category) ?>">

            <button type="submit">Filter</button>

        </form>

    </div>

    <!-- GRID -->
    <div class="grid">

        <?php foreach ($documents as $doc): ?>

            <div class="doc-card">

                <h3><?= htmlspecialchars($doc["title"]) ?></h3>

                <p><?= htmlspecialchars($doc["description"]) ?></p>

                <small>
                    Semester <?= $doc["semester"] ?> |
                    Period <?= $doc["period"] ?>
                </small>

                <br><br>

                <a href="../uploads/<?= urlencode($doc["stored_file_name"]) ?>" target="_blank">
                    View file
                </a>

            </div>

        <?php endforeach; ?>

    </div>

</main>

<?php include "../includes/footer.php"; ?>