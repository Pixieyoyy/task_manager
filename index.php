<?php
declare(strict_types=1);
session_start();

require_once __DIR__ . '/Task.php';
require_once __DIR__ . '/TaskRepository.php';

if (!isset($_SESSION['is_logged_in']) || $_SESSION['is_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

$repo = new TaskRepository(__DIR__ . '/tasks.json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        $title = trim($_POST['title'] ?? '');
        $deadline = trim($_POST['deadline'] ?? '') ?: null;
        if (!empty($title)) {
            $repo->add($title, $deadline);
        }
    }

    if ($action === 'complete') {
        $repo->complete((int) ($_POST['id'] ?? 0));
    }

    if ($action === 'delete') {
        $repo->delete((int) ($_POST['id'] ?? 0));
    }

    header('Location: index.php');
    exit;
}

$tasks = $repo->findAll();
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Manager</title>
    <style>
        body { font-family: sans-serif; max-width: 700px; margin: 40px auto; }
        .stats { margin: 16px 0; font-weight: 600; }
        li { margin: 8px 0; }
        form.inline { display: inline; margin-left: 8px; }
        .done { color: #16a34a; text-decoration: line-through; }
        .overdue { color: #dc2626; }
    </style>
</head>
<body>
    <h1>Task Manager</h1>
    <p>Привіт, <?= htmlspecialchars($_SESSION['user_name'] ?? 'Адміністратор') ?>! <a href="logout.php">Вийти</a></p>

    <div class="stats">
        Всього: <?= count($tasks) ?> |
        Виконано: <?= $repo->countCompleted() ?> |
        Прострочено: <?= $repo->countOverdue() ?>
    </div>

    <ul>
        <?php foreach ($tasks as $task): ?>
            <li class="<?= $task->isCompleted() ? 'done' : ($task->isOverdue() ? 'overdue' : '') ?>">
                <?= htmlspecialchars($task->getTitle()) ?>
                — <?= $task->getStatusLabel() ?>
                <?php if ($task->getDeadline()): ?>
                    (до <?= $task->getDeadline() ?>)
                <?php endif; ?>

                <?php if (!$task->isCompleted()): ?>
                    <form method="POST" class="inline">
                        <input type="hidden" name="action" value="complete">
                        <input type="hidden" name="id" value="<?= $task->getId() ?>">
                        <button type="submit">Виконано</button>
                    </form>
                <?php endif; ?>

                <form method="POST" class="inline">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="<?= $task->getId() ?>">
                    <button type="submit">Видалити</button>
                </form>
            </li>
        <?php endforeach; ?>
    </ul>

    <h3>Додати завдання</h3>
    <form method="POST">
        <input type="hidden" name="action" value="add">
        <input type="text" name="title" placeholder="Назва завдання" required>
        <input type="date" name="deadline">
        <button type="submit">Додати</button>
    </form>
</body>
</html>