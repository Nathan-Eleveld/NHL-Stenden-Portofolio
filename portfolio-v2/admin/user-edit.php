<?php

require_once "../auth/auth.php";
requireLogin();
requireAdmin();
require_once "../db/dbconnection.php";

$config = require __DIR__ . "/../config/config.php";

$id = $_GET["id"] ?? null;

if (!$id) {
    header("Location: users.php");
    exit;
}

/*
|--------------------------------------------------------------------------
| USER OPHALEN
|--------------------------------------------------------------------------
*/
$stmt = $db->prepare("SELECT * FROM users WHERE id = :id");
$stmt->execute([":id" => $id]);
$user = $stmt->fetch();

if (!$user) {
    die("User niet gevonden");
}

/*
|--------------------------------------------------------------------------
| UPDATE USER
|--------------------------------------------------------------------------
*/
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST["username"] ?? "");
    $role = $_POST["role"] ?? "user";
    $password = $_POST["password"] ?? "";

    if ($username !== "") {

        // basis update
        if ($password !== "") {

            // met password update
            $stmt = $db->prepare("
                UPDATE users
                SET username = :username,
                    role = :role,
                    password_hash = :password
                WHERE id = :id
            ");

            $stmt->execute([
                ":username" => $username,
                ":role" => $role,
                ":password" => password_hash($password, PASSWORD_DEFAULT),
                ":id" => $id
            ]);

        } else {

            // zonder password update
            $stmt = $db->prepare("
                UPDATE users
                SET username = :username,
                    role = :role
                WHERE id = :id
            ");

            $stmt->execute([
                ":username" => $username,
                ":role" => $role,
                ":id" => $id
            ]);
        }

        header("Location: users.php");
        exit;
    }
}

?>

<?php include "../includes/header.php"; ?>

<div class="container">

    <h2>User bewerken</h2>

    <div class="card">

        <form method="POST">

            <label>Username</label>
            <input type="text"
                   name="username"
                   value="<?= htmlspecialchars($user["username"]) ?>"
                   required>

            <label>Role</label>
            <select name="role">
                <option value="user" <?= $user["role"] === "user" ? "selected" : "" ?>>User</option>
                <option value="admin" <?= $user["role"] === "admin" ? "selected" : "" ?>>Admin</option>
            </select>

            <label>Nieuw password (optioneel)</label>
            <input type="password" name="password" placeholder="Laat leeg om niet te wijzigen">

            <br>

            <button type="submit">Opslaan</button>

            <a href="<?= $config['base_url'] ?>/admin/users.php">
                Terug
            </a>

        </form>

    </div>

</div>

<?php include "../includes/footer.php"; ?>