<?php
session_start();
header("X-Frame-Options: DENY");
header("X-Content-Type-Options: nosniff");
header("Referrer-Policy: no-referrer");

$_SESSION['csrf'] ??= bin2hex(random_bytes(32));
require 'db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
     
if (!is_string($_POST['csrf'] ?? null) ||
        !hash_equals($_SESSION['csrf'], $_POST['csrf'])) {
        exit('Invalid request');
    }

    $user = trim($_POST['user'] ?? '');
    $pass = $_POST['pass'] ?? '';
    $confirm = $_POST['confirm'] ?? '';

    if ($user === '' || strlen($user) > 50 ||
        strlen($pass) < 8 || strlen($pass) > 72 ||
        $pass !== $confirm) {

        $error = 'Enter a username matching passwords.';

    } else {
        try {
            $pdo = get_db();

            $stmt = $pdo->prepare(
                "INSERT INTO users (user, pass) VALUES (?, ?)"
            );

           $stmt->execute([$user, password_hash($pass, PASSWORD_DEFAULT)]);

            header('Location: index.php?registered=1');
            exit;

        } catch (PDOException $ex) {
            $error = 'cant create acount.';
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Register oage welcome</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body class="hassans-page-centerer">

    <h1>Create an account</h1>

    <?php if ($error): ?>
        <p class="error"><?= $error ?></p>
    <?php endif; ?>

    <form method="post" action="register.php">

    <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">

        <label for="user">Username</label>
        <input type="text" id="user" name="user" required>

        <label for="pass">Password</label>
        <input type="password" id="pass" name="pass" required>

        <label for="confirm">Confirm password</label>
        <input type="password" id="confirm" name="confirm" required>

        <button type="submit" class="btn">Register </button>

    </form>

    <p><a href="index.php">login page</a></p>

</body>
</html>