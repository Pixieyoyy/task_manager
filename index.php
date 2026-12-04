<?php
$appName = "Task Manager";
$taskTitle = "Вивчити основи PHP, масиви, функції та роботу з форматуванням тексту";
$taskTimeEstimate = 3;
$isCompleted = false;

function formatTitle($text, $maxLength = 20) {
    if (mb_strlen($text) > $maxLength) {
        return mb_substr($text, 0, $maxLength) . "...";
    }
    return $text;
}

function getCurrentGreeting() {
    $hour = (int) date('H');

    if ($hour >= 6 && $hour < 12) {
        return "Доброго ранку";
    } elseif ($hour >= 12 && $hour < 18) {
        return "Добрий день";
    } elseif ($hour >= 18 && $hour < 24) {
        return "Добрий вечір";
    } else {
        return "Доброї ночі";
    }
}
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
        <p><?= getCurrentGreeting() ?></p>
    </header>
    <main>
        <h2>Список завдань</h2>
        <ul>
            <li class="<?= $isCompleted ? 'task-done' : 'task-pending' ?>">
                <?= formatTitle($taskTitle) ?> (орієнтовний час: <?= $taskTimeEstimate ?> год.)
                <?php if ($isCompleted): ?>
                    — Виконано
                <?php else: ?>
                    — В процесі
                <?php endif; ?>
            </li>
        </ul>
    </main>
</body>
</html>