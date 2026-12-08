<?php
session_start();
require 'db.php';
$pdo = get_db();

// INSECURE (IDOR): trusts the user id from the URL instead of the session
$user_id = $_GET['user_id'] ?? 1;

// INSECURE (SQL injection): the URL value goes straight into the query
$sql = "SELECT * FROM entries WHERE user_id = $user_id ORDER BY created_at DESC";
$rows = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
?> 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Past Entries</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body class="body-entries">

<?php include 'nav.php'; ?>
<div class="container-entries">
    <div class="entries-wrapper">
        <h1>Past entries</h1>

        <?php if (empty($rows)): ?>
            <p>No entries yet.</p>
        <?php endif; ?>

        <?php $total = count($rows); ?>
        <?php foreach ($rows as $index => $row): ?>
            <details class="entry">

            
            <summary>
                    Entry <?= $total - $index ?> · <?= $row['created_at'] ?><?= $row['is_draft'] ? ' (draft)' : '' ?>
                </summary>
                <div class="entry-body">
                    <h3>What happened?</h3>
                    <p><?= $row['situation'] ?></p>

                    <h3>What went through your mind?</h3>
                    <p><?= $row['thought'] ?></p>

                    <h3>Facts that support the thought</h3>
                    <p><?= $row['facts_for'] ?></p>

                    <h3>Facts that contradict the thought</h3>
                    <p><?= $row['facts_against'] ?></p>

                    <h3>Bigger picture</h3>
                    <p><?= $row['bigger_picture'] ?></p>

                    <h3>What could you do differently?</h3>
                    <p><?= $row['alternative_action'] ?></p>

                    <p>Mood: <?= $row['mood_before'] ?> → <?= $row['mood_after'] ?></p>
                </div>

<div class="entry-actions">
    <a href="edit_entry.php?id=<?= $row['id'] ?>" class="btn btn-small btn-edit">Edit</a>
    <form method="post" action="delete_entry.php" onsubmit="return confirm('Delete this entry?');">
        <input type="hidden" name="id" value="<?= $row['id'] ?>">
        <button type="submit" class="btn btn-small btn-delete">Delete</button>
    </form>
</div>

            </details>
        <?php endforeach; ?>

        <a href="dashboard.php" class="back-link">Back to dashboard</a>
    </div>
</div>

    <script src="assets/nav.js" defer></script>

</body>
</html>