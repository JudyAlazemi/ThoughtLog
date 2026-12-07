<?php
session_start();
require 'db.php';
$pdo = get_db();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM entries WHERE id = ? AND user_id = ?");
$stmt->execute([$id, $user_id]);
$entry = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$entry) {
    header('Location: entries.php');
    exit;
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $situation          = trim($_POST['situation']);
    $mood_before        = $_POST['mood_before'];
    $thought            = trim($_POST['thought']);
    $facts_for          = trim($_POST['facts_for']);
    $facts_against      = trim($_POST['facts_against']);
    $bigger_picture     = trim($_POST['bigger_picture']);
    $mood_after         = $_POST['mood_after'];
    $alternative_action = trim($_POST['alternative_action']);

    if ($situation === '' || $thought === '' || $facts_for === '' || $facts_against === '' || $bigger_picture === '' || $alternative_action === '') {
        $message = "Please fill in all fields before saving.";
        $entry = array_merge($entry, compact('situation', 'mood_before', 'thought', 'facts_for', 'facts_against', 'bigger_picture', 'mood_after', 'alternative_action'));
    } else {
        $stmt = $pdo->prepare("UPDATE entries SET situation = ?, mood_before = ?, thought = ?, facts_for = ?, facts_against = ?,
                                bigger_picture = ?, mood_after = ?, alternative_action = ? WHERE id = ? AND user_id = ?");
        $stmt->execute([$situation, $mood_before, $thought, $facts_for, $facts_against, $bigger_picture, $mood_after, $alternative_action, $id, $user_id]);
        header('Location: entries.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit entry</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<?php include 'nav.php'; ?>

<?php if ($message): ?>
    <p><?= htmlspecialchars($message) ?></p>
<?php endif; ?>

<form method="post" action="edit_entry.php?id=<?= $entry['id'] ?>">
<div class="container-dashboard">
    <div class="form-dashboard">

        <div class="q1 question">
            <label for="situation">What Happened?</label>
            <textarea id="situation" name="situation" required><?= htmlspecialchars($entry['situation']) ?></textarea>
        </div>

        <div class="q2 question">
            <label for="mood_before">Mood Before</label>
            <select id="mood_before" name="mood_before" required>
                <?php foreach (range(1, 10) as $i): ?>
                    <option value="<?= $i ?>" <?= $entry['mood_before'] == $i ? 'selected' : '' ?>><?= $i ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="q3 question">
            <label for="thought">What went through your mind?</label>
            <textarea id="thought" name="thought" required><?= htmlspecialchars($entry['thought']) ?></textarea>
        </div>  

        <div class="q4 question">
            <label for="facts_for">Facts that support the thought</label>
            <textarea id="facts_for" name="facts_for" required><?= htmlspecialchars($entry['facts_for']) ?></textarea>
        </div>

        <div class="q5 question">
            <label for="facts_against">Facts that contradict the thought</label>
            <textarea id="facts_against" name="facts_against" required><?= htmlspecialchars($entry['facts_against']) ?></textarea>
        </div>

        <div class="q6 question">
            <label for="bigger_picture">Bigger picture</label>
            <textarea id="bigger_picture" name="bigger_picture" required><?= htmlspecialchars($entry['bigger_picture']) ?></textarea>
        </div>

        <div class="q7 question">
            <label for="mood_after">Mood After</label>
            <select id="mood_after" name="mood_after" required>
                <?php foreach (range(1, 10) as $i): ?>
                    <option value="<?= $i ?>" <?= $entry['mood_after'] == $i ? 'selected' : '' ?>><?= $i ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="q8 question">
            <label for="alternative_action">What could you do differently?</label>
            <textarea id="alternative_action" name="alternative_action" required><?= htmlspecialchars($entry['alternative_action']) ?></textarea>
        </div>

        

        <div class="buttons">
            <a href="entries.php" class="btn">Cancel</a>
            <button type="submit" class="btn">Save changes</button>
        </div>
    </div>
</div>
</form>

<script src="assets/nav.js" defer></script>
<script src="assets/script.js" defer></script>
</body>
</html>