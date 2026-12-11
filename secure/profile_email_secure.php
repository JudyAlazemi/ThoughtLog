<?php
session_start();
require 'db.php';
$pdo = get_db();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
$user_id = $_SESSION['user_id'];

if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

$error = '';
$changed = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) {
        http_response_code(403);
        $error = 'CSRF token missing or invalid: rejected.';
    } else {
        $stmt = $pdo->prepare("UPDATE users SET contact_email = ? WHERE id = ?");
        $stmt->execute([trim($_POST['contact_email'] ?? ''), $user_id]);
        $changed = true;
    }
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
<h1>Contact email (secure)</h1>
<p>Current: <strong><?= htmlspecialchars($email ?? '') ?></strong></p>
<?php if ($changed): ?><p style="color:green">Updated.</p><?php endif; ?>
<?php if ($error): ?><p class="error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
<form method="POST" action="profile_email_secure.php">
    <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf']) ?>">
    <input type="email" name="contact_email" required>
    <button type="submit" class="btn">Save</button>
</form>
</body></html>