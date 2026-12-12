<?php
session_start();
$appName = "Task Manager";

$tasks = [
    [
        'id' => 1,
        'title' => 'Виконати лабораторну роботу №5 з масивів та циклів',
        'priority' => 'High',
        'is_completed' => false
    ],
    [
        'id' => 2,
        'title' => 'Повторити основи PHP',
        'priority' => 'Medium',
        'is_completed' => true
    ],
    [
        'id' => 3,
        'title' => 'Зробити скріншот для звіту',
        'priority' => 'Low',
        'is_completed' => false
    ],
    [
        'id' => 4,
        'title' => 'Закомітити зміни в GitHub',
        'priority' => 'High',
        'is_completed' => true
    ],
    [
        'id' => 5,
        'title' => 'Перевірити роботу циклу foreach',
        'priority' => 'Medium',
        'is_completed' => false
    ]
];

function formatTitle($text, $maxLength = 30) {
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
        .priority {
            font-size: 0.85em;
            margin-left: 8px;
            color: #9ca3af;
        }
    </style>
</head>
<body>
    <header>
       <?php if (isset($_SESSION['is_logged_in']) && $_SESSION['is_logged_in'] === true): ?>
    <p>Привіт, <?= $_SESSION['user_name'] ?>! <a href="logout.php">Вийти</a></p>
<?php else: ?>
    <p>Ви увійшли як Гість. <a href="login.php">Увійти</a></p>
<?php endif; ?>
    </header>
    <main>
        <p><a href="create.php">Додати нове завдання</a></p>
        <h2>Список завдань</h2>
        <ul>
            <?php foreach ($tasks as $task): ?>
                <li class="<?= $task['is_completed'] ? 'task-done' : 'task-pending' ?>">
                    <?= formatTitle($task['title']) ?>
                    <span class="priority">(<?= $task['priority'] ?>)</span>
                    <?php if ($task['is_completed']): ?>
                        — Виконано
                    <?php else: ?>
                        — В процесі
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ul>
    </main>
</body>
</html>