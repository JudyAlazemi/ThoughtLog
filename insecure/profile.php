<?php
session_start();
require 'db.php';
$pdo = get_db();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// INSECURE (IDOR): trusts the user id from the URL instead of the session
$user_id = $_GET['user_id'] ?? $_SESSION['user_id'];

$stmt = $pdo->prepare("SELECT user, created_at FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

$stmt = $pdo->prepare("SELECT COUNT(*) AS total FROM entries WHERE user_id = ?");
$stmt->execute([$user_id]);
$count = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

$joined = date('F j, Y', strtotime($user['created_at']));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Profile</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<?php include 'nav.php'; ?>

<div class="container-profile">
    <div class="profile-wrapper">
        <h1>Your profile</h1>

        <p class="profile-greeting">
            Hello, <?= htmlspecialchars($user['user']) ?>.<br>
            Entries logged: <?= $count ?>
        </p>

        <div class="profile-actions">
            <a href="dashboard.php" class="btn btn-wide">Log entry &rarr;</a>
            <a href="entries.php?user_id=<?= htmlspecialchars($user_id) ?>" class="btn btn-wide btn-outline">View past entries</a>        </div>

        <p class="profile-logout">
            <a href="logout.php" class="btn btn-logout">Log out</a>
        </p>    

        <p class="joined-text">joined <?= $joined ?>.</p>
    </div>
</div>

<script src="assets/nav.js" defer></script>
</body>
</html>