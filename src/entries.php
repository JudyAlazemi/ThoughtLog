<?php
session_start();
require 'db.php';
$pdo = get_db();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$search = trim($_GET['q'] ?? '');

$sql = "SELECT * FROM entries WHERE user_id = ?";
$params = [$user_id];

if ($search !== '') {
    $sql .= " AND (situation LIKE ? OR thought LIKE ? OR facts_for LIKE ?
              OR facts_against LIKE ? OR bigger_picture LIKE ? OR alternative_action LIKE ?)";
    $like = '%' . $search . '%';
    $params = array_merge($params, array_fill(0, 6, $like));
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
    <input type="text" name="q" value="<?= htmlspecialchars($search) ?>" placeholder="Search entries...">
    <button type="submit" class="btn btn-small">Search</button>
        </form>


        <?php foreach ($rows as $index => $row): ?>
            <details class="entry">

            
            <summary>
                    Entry <?= $total - $index ?> · <?= htmlspecialchars($row['created_at']) ?><?= $row['is_draft'] ? ' (draft)' : '' ?>
                </summary>
                <div class="entry-body">
                    <h3>What happened?</h3>
                    <p><?= htmlspecialchars($row['situation']) ?></p>

                    <h3>What went through your mind?</h3>
                    <p><?= htmlspecialchars($row['thought']) ?></p>

                    <h3>Facts that support the thought</h3>
                    <p><?= htmlspecialchars($row['facts_for']) ?></p>

                    <h3>Facts that contradict the thought</h3>
                    <p><?= htmlspecialchars($row['facts_against']) ?></p>

                    <h3>Bigger picture</h3>
                    <p><?= htmlspecialchars($row['bigger_picture']) ?></p>

                    <h3>What could you do differently?</h3>
                    <p><?= htmlspecialchars($row['alternative_action']) ?></p>

                    <p>Mood: <?= (int) $row['mood_before'] ?> → <?= (int) $row['mood_after'] ?></p>
                </div>

<div class="entry-actions">
    <a href="edit_entry.php?id=<?= (int) $row['id'] ?>" class="btn btn-small btn-edit">Edit</a>
    <form method="post" action="delete_entry.php" onsubmit="return confirm('Delete this entry?');">
        <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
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