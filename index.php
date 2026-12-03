<?php
$appName = "Task Manager";
$taskTitle = "Вивчити основи PHP";
$taskTimeEstimate = 3;
$isCompleted = false;
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $appName ?></title>
    <style>
        .task-done {
            color: #16a34a;
            text-decoration: line-through;
        }
        .task-pending {
            color: #6b7280;
        }
    </style>
</head>
<body>
    <header>
        <h1><?= $appName ?></h1>
    </header>
    <main>
        <h2>Список завдань</h2>
        <ul>
            <li class="<?= $isCompleted ? 'task-done' : 'task-pending' ?>">
                <?= $taskTitle ?> (орієнтовний час: <?= $taskTimeEstimate ?> год.)
                <?php if ($isCompleted): ?>
                    — ✔️ Виконано
                <?php else: ?>
                    — 🕒 В процесі
                <?php endif; ?>
            </li>
        </ul>
    </main>
</body>
</html>