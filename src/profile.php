<?php
session_start();
require 'db.php';
$pdo = get_db();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("SELECT user FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

$stmt = $pdo->prepare("SELECT COUNT(*) AS total FROM entries WHERE user_id = ?");
$stmt->execute([$user_id]);
$count = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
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

    <a href="dashboard.php">Back to dashboard</a>
    <h1>Your profile</h1>
    <p>Username: <?= htmlspecialchars($user['user']) ?></p>
    <p>Entries logged: <?= $count ?></p>
    <a href="logout.php">Log out</a>

    <script src="assets/nav.js" defer></script>

</body>
</html>