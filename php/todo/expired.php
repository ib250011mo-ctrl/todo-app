<?php
require_once __DIR__ . '/../db/db.php';

$today = date('Y-m-d');
$stmt = $pdo->prepare("SELECT * FROM todos WHERE due_date < :today AND completed = 0 ORDER BY priority ASC, due_date ASC");
$stmt->execute(['today' => $today]);
$expiredTodos = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>期限切れのTODO</title>
</head>
<body>
    <h1>期限切れのTODO</h1>
    <ul>
    <?php foreach ($expiredTodos as $todo): ?>
        <li>
            <?= htmlspecialchars($todo['task']) ?>（期限：<?= $todo['due_date'] ?>）
        </li>
    <?php endforeach; ?>
    </ul>
    <a href="/expired">← 戻る</a>
</body>
</html>