<?php
    require_once "auth/auth.php";
    requireLogin();
    require_once "db/dbconnection.php";

    $errors = [];

    if ($_SERVER["REQUEST_METHOD"] === "POST") {

        $newPassword = $_POST["password"] ?? "";

        if (strlen($newPassword) < 6) {
            $errors[] = "Wachtwoord moet minimaal 6 tekens zijn.";
        }

        if (empty($errors)) {

            $hash = password_hash($newPassword, PASSWORD_DEFAULT);

            $stmt = $db->prepare("
                UPDATE users
                SET password_hash = :hash,
                    must_change_password = 0
                WHERE id = :id
            ");

            $stmt->execute([
                ":hash" => $hash,
                ":id" => $_SESSION["user_id"]
            ]);

            $_SESSION["must_change_password"] = 0;

            header("Location: index.php");
            exit;
        }
    }
?>

<h2>Nieuw wachtwoord instellen</h2>

<?php foreach ($errors as $e): ?>
    <p style="color:red;"><?= htmlspecialchars($e) ?></p>
<?php endforeach; ?>

<form method="post">
    <input type="password" name="password" placeholder="Nieuw wachtwoord">
    <button type="submit">Opslaan</button>
</form>