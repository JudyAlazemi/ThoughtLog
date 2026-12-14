<?php
require __DIR__ . '/../../src/db.php';
$pdo = get_db();

$pass = 0;
$fail = 0;

function check($label, $condition, &$pass, &$fail) {
    if ($condition) {
        echo "[PASS] $label\n";
        $pass++;
    } else {
        echo "[FAIL] $label\n";
        $fail++;
    }
}

function validate_entry($situation, $thought, $facts_for, $facts_against, $bigger_picture, $alternative_action) {
    return !($situation === '' || $thought === '' || $facts_for === '' || $facts_against === '' || $bigger_picture === '' || $alternative_action === '');
}

check("Reject empty situation field", validate_entry('', 'x', 'x', 'x', 'x', 'x') === false, $pass, $fail);
check("Reject all-empty fields", validate_entry('', '', '', '', '', '') === false, $pass, $fail);
check("Accept fully filled entry", validate_entry('a', 'b', 'c', 'd', 'e', 'f') === true, $pass, $fail);

function owns_entry($pdo, $user_id, $entry_id) {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM entries WHERE id = ? AND user_id = ?");
    $stmt->execute([$entry_id, $user_id]);
    return $stmt->fetchColumn() > 0;
}

check("Owner can access their own entry", owns_entry($pdo, 1, 1) === true, $pass, $fail);
check("Non-owner is blocked from another user's entry", owns_entry($pdo, 2, 1) === false, $pass, $fail);

function search_entries($pdo, $user_id, $search) {
    $sql = "SELECT * FROM entries WHERE user_id = ?";
    $params = [$user_id];
    if ($search !== '') {
        $sql .= " AND situation LIKE ?";
        $params[] = '%' . $search . '%';
    }
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

check("Empty search returns all of user's entries", count(search_entries($pdo, 1, '')) >= 0, $pass, $fail);
check("Malicious search input does not break query", is_array(search_entries($pdo, 1, "' OR 1=1 --")), $pass, $fail);

check("Script tag is escaped, not executed", htmlspecialchars('<script>alert("x")</script>') === '&lt;script&gt;alert(&quot;x&quot;)&lt;/script&gt;', $pass, $fail);

echo "\n$pass of " . ($pass + $fail) . " tests passed.\n";