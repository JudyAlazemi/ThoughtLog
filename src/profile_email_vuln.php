<?php
session_start();
require 'db.php';
$pdo = get_db();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
$user_id = $_SESSION['user_id'];

// THE BUG: acts on $_REQUEST (GET or POST), no proof the request came from this page
if (isset($_REQUEST['contact_email'])) {
    $stmt = $pdo->prepare("UPDATE users SET contact_email = ? WHERE id = ?");
    $stmt->execute([trim($_REQUEST['contact_email']), $user_id]);
    $changed = true;
}

$stmt = $pdo->prepare("SELECT contact_email FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$email = $stmt->fetch(PDO::FETCH_ASSOC)['contact_email'];
?>
<!DOCTYPE html>
<html><head><title>Contact email</title>
<link rel="stylesheet" href="assets/style.css"></head>
<body>
<?php include 'nav.php'; ?>
<h1>Contact email (insecure)</h1>
<p>Current: <strong><?= htmlspecialchars($email ?? '') ?></strong></p>
<?php if (!empty($changed)): ?><p style="color:green">Updated.</p><?php endif; ?>
<form method="POST" action="profile_email_vuln.php">
    <input type="email" name="contact_email" required>
    <button type="submit" class="btn">Save</button>
</form>
</body></html>