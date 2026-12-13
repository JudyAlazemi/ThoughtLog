<?php
session_start();
require 'db.php';
$pdo = get_db();

// IDOR vulnerability: user_id is taken from GET parameters without validation

$user_id = $_GET['user_id'] ?? 1;

$search = trim($_GET['q'] ?? '');

// INSECURE (SQL injection): $user_id goes straight into the query string
$sql = "SELECT * FROM entries WHERE user_id = $user_id";
$params = [];

if ($search !== '') {
    $sql .= " AND (situation LIKE ? OR thought LIKE ? OR facts_for LIKE ?
              OR facts_against LIKE ? OR bigger_picture LIKE ? OR alternative_action LIKE ?)";
    $like = '%' . $search . '%';
    $params = array_fill(0, 6, $like);
}

$sql .= " ORDER BY created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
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
           <p><?= $search !== '' ? 'No entries match "' . htmlspecialchars($search) . '".' : 'No entries yet.' ?></p>
        <?php endif; ?>

        <?php $total = count($rows); ?>

        <form method="get" action="entries.php" class="search-form">
    <input type="hidden" name="user_id" value="<?= htmlspecialchars($user_id) ?>">
    <input type="text" name="q" value="<?= htmlspecialchars($search) ?>" placeholder="Search entries...">
    <button type="submit" class="btn btn-small">Search</button>
        </form>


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