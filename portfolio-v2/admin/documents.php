<?php

require_once "../auth/auth.php";
requireLogin();
requireAdmin();
require_once "../db/dbconnection.php";

$config = require __DIR__ . "/../config/config.php";

$stmt = $db->query("SELECT * FROM documents ORDER BY upload_date DESC");
$documents = $stmt->fetchAll();

?>

<?php include "../includes/header.php"; ?>
<?php include "../includes/navbar.php"; ?>

<main class="main">

    <div class="topbar">
        <h1>Admin Documents</h1>

        <a href="<?= $config['base_url'] ?>/admin/document-create.php">
            <button>+ New document</button>
        </a>
    </div>

    <div class="grid">

        <?php foreach ($documents as $doc): ?>

            <div class="doc-card">

                <h3><?= htmlspecialchars($doc["title"]) ?></h3>

                <p><?= htmlspecialchars($doc["description"]) ?></p>

                <small>
                    S<?= $doc["semester"] ?> | P<?= $doc["period"] ?>
                </small>

                <br><br>

                <a href="<?= $config['base_url'] ?>/admin/document-edit.php?id=<?= $doc["id"] ?>">✏ Edit</a>
                |
                <a href="<?= $config['base_url'] ?>/admin/document-delete.php?id=<?= $doc["id"] ?>"
                   onclick="return confirm('Weet je het zeker?')">
                   🗑 Delete
                </a>

            </div>

        <?php endforeach; ?>

    </div>

</main>

<?php include "../includes/footer.php"; ?>