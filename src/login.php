<?php
session_start();
require __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    
    header('Location: index.php');
    exit;
}

$token = $_POST['csrf'] ?? '';

if (empty($_SESSION['csrf']) || !is_string($token) || !hash_equals($_SESSION['csrf'], $token)) {
    exit('Invalid request');
}

$user = $_POST['user'] ?? '';
$pass = $_POST['pass'] ?? '';

$pdo = get_db();

$stmt = $pdo->prepare("SELECT * FROM users WHERE user = ?");
$stmt->execute([$user]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);

$pdo = get_db();

if ($row && password_verify($pass, $row['pass'])) {
    session_regenerate_id(true);
    $_SESSION['user'] = $row['user'];
     $_SESSION['user_id'] = (int)$row['id'];
    header('Location: dashboard.php');
    exit;
}

header('Location: index.php?error=1');
exit;
