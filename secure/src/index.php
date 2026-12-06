<?php 
session_start();
header("X-Frame-Options: DENY");
header("X-Content-Type-Options: nosniff");
header("Referrer-Policy: no-referrer");

$_SESSION['csrf'] ??= bin2hex(random_bytes(32));
?>
<!DOCTYPE html>

<html>
<head>
    <meta charset="UTF-8">
    <title> Login</title>
    <link rel="stylesheet" href="assets/style.css">

    
</head>
<body class="hassans-page-centerer">
    <h1>Log in</h1>

    <?php if (isset($_GET['error'])): ?>
        <p class="error">Invalid username or password.</p>
    <?php endif; ?>

    <?php if (isset($_GET['registered'])): ?>
        <p>Account created you can now login.</p>
    <?php endif; ?>


    <form action="login.php" method="post">
        <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">
        <label for="user">Username</label>
        <input type="text" id="user" name="user" required autofocus>

        <label for="pass">Password</label>
        <input type="password" id="pass" name="pass" required>

        <button type="submit" class="btn" >Log in</button>  
    </form>
    
  
    <p><a href="register.php">sing up</a></p>
    
</body>
</html>
