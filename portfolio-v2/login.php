<?php

require_once __DIR__ . "/db/dbconnection.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$config = require __DIR__ . "/config/config.php";

$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($username === "" || $password === "") {
        $errors[] = "Vul alle velden in.";
    }

    if (empty($errors)) {

        $stmt = $db->prepare("
            SELECT *
            FROM users
            WHERE username = :username
            LIMIT 1
        ");

        $stmt->execute([
            ":username" => $username
        ]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user["password_hash"])) {

            // session opzetten
            $_SESSION["user_id"] = $user["id"];
            $_SESSION["username"] = $user["username"];
            $_SESSION["role"] = $user["role"];

            // 🔥 CORRECTE REDIRECT (BELANGRIJK FIX)
            header("Location: " . $config["base_url"] . "/index.php");
            exit;

        } else {
            $errors[] = "Onjuiste login gegevens.";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Login</title>

    <link rel="stylesheet" href="<?= $config['base_url'] ?>/css/login.css">
</head>
<body>

<div class="login-container">

    <h2>🐼 Login</h2>

    <?php if (!empty($errors)): ?>
        <?php foreach ($errors as $e): ?>
            <div class="login-error">
                <?= htmlspecialchars($e) ?>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <form method="POST">

        <input type="text"
               name="username"
               placeholder="Username"
               value="<?= htmlspecialchars($_POST["username"] ?? "") ?>">

        <input type="password"
               name="password"
               placeholder="Password">

        <button type="submit">Login</button>

    </form>

    <div class="login-footer">
        Panda Portfolio System 🐼
    </div>

</div>

</body>
</html>