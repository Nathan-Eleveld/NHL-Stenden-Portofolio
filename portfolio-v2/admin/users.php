<?php

require_once "../auth/auth.php";
requireLogin();
requireAdmin();
require_once "../db/dbconnection.php";

$config = require __DIR__ . "/../config/config.php";

/*
|--------------------------------------------------------------------------
| CREATE USER
|--------------------------------------------------------------------------
*/
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";
    $role = $_POST["role"] ?? "user";

    if ($username !== "" && $password !== "") {

        $stmt = $db->prepare("
            INSERT INTO users (username, password_hash, role, must_change_password, created_at)
            VALUES (:username, :password, :role, 0, NOW())
        ");

        $stmt->execute([
            ":username" => $username,
            ":password" => password_hash($password, PASSWORD_DEFAULT),
            ":role" => $role
        ]);
    }
}

/*
|--------------------------------------------------------------------------
| USERS OPHALEN
|--------------------------------------------------------------------------
*/
$stmt = $db->query("SELECT * FROM users ORDER BY id DESC");
$users = $stmt->fetchAll();

?>

<?php include "../includes/header.php"; ?>
<?php include "../includes/navbar.php"; ?>

<main class="main">

    <!-- TOP BAR -->
    <div class="topbar">

        <h1>👤 Users</h1>

        <button onclick="document.getElementById('modal').classList.add('show')">
            + Nieuwe user
        </button>

    </div>

    <!-- OVERVIEW CARD -->
    <div class="card">
        <strong>Totaal users:</strong> <?= count($users) ?>
    </div>

    <!-- MODAL -->
    <div id="modal" class="modal">

        <div class="modal-content">

            <div class="modal-header">
                <h2>Nieuwe user</h2>
                <button onclick="document.getElementById('modal').classList.remove('show')">
                    ✕
                </button>
            </div>

            <form method="POST">

                <label>Username</label>
                <input type="text" name="username" required>

                <label>Password</label>
                <input type="password" name="password" required>

                <label>Role</label>
                <select name="role">
                    <option value="user">User</option>
                    <option value="admin">Admin</option>
                </select>

                <br>

                <button type="submit">Create user</button>

            </form>

        </div>

    </div>

    <!-- USERS GRID -->
    <div class="grid">

        <?php foreach ($users as $user): ?>

            <div class="doc-card user-card">

                <div>

                    <h3><?= htmlspecialchars($user["username"]) ?></h3>

                    <span class="badge <?= $user["role"] ?>">
                        <?= htmlspecialchars($user["role"]) ?>
                    </span>

                </div>

                <div class="actions">

                    <a class="edit"
                       href="<?= $config['base_url'] ?>/admin/user-edit.php?id=<?= $user["id"] ?>">
                        ✏ Edit
                    </a>

                    <a class="delete"
                       href="<?= $config['base_url'] ?>/admin/user-delete.php?id=<?= $user["id"] ?>"
                       onclick="return confirm('Weet je het zeker?')">
                        🗑 Delete
                    </a>

                </div>

            </div>

        <?php endforeach; ?>

    </div>

</main>

<?php include "../includes/footer.php"; ?>

<!-- MODAL SCRIPT -->
<script>
document.addEventListener("click", function(e) {

    const modal = document.getElementById("modal");

    if (e.target === modal) {
        modal.classList.remove("show");
    }

});
</script>