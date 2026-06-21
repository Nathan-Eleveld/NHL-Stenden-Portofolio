<?php

    $msgs = [];

    if($_SERVER["REQUEST_METHOD"] === "POST"){

        $user = filter_input(INPUT_POST, "username", FILTER_SANITIZE_SPECIAL_CHARS);
        $pass = filter_input(INPUT_POST, "password");

        if(!$user){
            $msgs[] = "Invalid username";
        }

        if(!$pass){
            $msgs[] = "Invalid password";
        }

        if(empty($msgs)){

            require_once("../dbconnection/dbconnection.php");

            try{

                $stmt = $dbConnection->prepare("
                    SELECT username, password, role
                    FROM users
                    WHERE username = :username
                    LIMIT 1
                ");

                $stmt->bindParam(":username", $user, PDO::PARAM_STR);
                $stmt->execute();

                $result = $stmt->fetch(PDO::FETCH_ASSOC);

                if($result && password_verify($pass, $result["password"])){

                    session_start();

                    $_SESSION["username"] = $result["username"];
                    $_SESSION["role"] = $result["role"];

                    header("Location: ../index.php");
                    exit;

                } else {

                    $msgs[] = "Invalid username or password";

                }

            } catch(PDOException $e){

                // log error intern
                error_log($e->getMessage());

                // generieke fout voor gebruiker
                $msgs[] = "Something went wrong. Please try again later.";

            }
        }
    }

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>

    <div class="login-container">
    <h2>Inloggen</h2>

    <?php if(!empty($msgs)): ?>
        <div class="errors">
            <?php foreach($msgs as $msg): ?>
                <p><?=htmlspecialchars($msg)?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form action="<?=htmlspecialchars($_SERVER['PHP_SELF'])?>" method="post">

    <div class="form-group">
    <label for="username">Gebruikersnaam</label>
    <input type="text" id="username" name="username" required>
    </div>

    <div class="form-group">
    <label for="password">Wachtwoord</label>
    <input type="password" id="password" name="password" required>
    </div>

    <button type="submit">Login</button>

    </form>
    </div>

</body>
</html>