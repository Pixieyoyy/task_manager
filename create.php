<?php
session_start();

if (!isset($_SESSION['is_logged_in']) || $_SESSION['is_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = htmlspecialchars(trim($_POST['title'] ?? ''));
    $description = htmlspecialchars(trim($_POST['description'] ?? ''));
    $priority = htmlspecialchars(trim($_POST['priority'] ?? 'Medium'));

    if (empty($title)) {
        $errors[] = "Поле Назва є обов'язковим для заповнення!";
    }

    if (empty($description)) {
        $errors[] = "Поле Опис є обов'язковим для заповнення!";
    }

    if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
        $file = $_FILES['avatar'];
        $maxSize = 2 * 1024 * 1024;

        if ($file['size'] > $maxSize) {
            $errors[] = "Файл завеликий! Максимум 2 МБ.";
        }

        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png'];

        if (!in_array($extension, $allowed)) {
            $errors[] = "Дозволені лише файли JPG та PNG.";
        }
    }

    if (empty($errors)) {
        if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
            if (!is_dir('uploads')) {
                mkdir('uploads', 0755, true);
            }
            $destination = 'uploads/' . basename($_FILES['avatar']['name']);
            move_uploaded_file($_FILES['avatar']['tmp_name'], $destination);
        }

        echo "<pre>";
        var_dump($_POST);
        echo "\n\n";
        var_dump($_FILES);
        echo "</pre>";
    }
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Створити завдання</title>
    <style>
        body { font-family: sans-serif; max-width: 600px; margin: 40px auto; }
        label { display: block; margin-top: 12px; font-weight: 600; }
        input, textarea, select { width: 100%; padding: 8px; margin-top: 4px; }
        button { margin-top: 16px; padding: 10px 20px; }
        a { display: inline-block; margin-top: 20px; }
        .alert-danger {
            background: #fee2e2;
            color: #b91c1c;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 16px;
        }
        .alert-danger p { margin: 4px 0; }
    </style>
</head>
<body>
    <h1>Створити нове завдання</h1>
    <a href="index.php">Повернутись до списку</a>

    <?php if (!empty($errors)): ?>
        <div class="alert-danger">
            <?php foreach ($errors as $error): ?>
                <p><?= $error ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form action="create.php" method="POST" enctype="multipart/form-data">
        <label>Назва завдання</label>
        <input type="text" name="title" value="<?= $title ?>">

        <label>Опис</label>
        <textarea name="description" rows="4"><?= $description ?></textarea>

        <label>Пріоритет</label>
        <select name="priority">
            <option value="Low" <?= $priority === 'Low' ? 'selected' : '' ?>>Low</option>
            <option value="Medium" <?= $priority === 'Medium' ? 'selected' : '' ?>>Medium</option>
            <option value="High" <?= $priority === 'High' ? 'selected' : '' ?>>High</option>
        </select>

        <label>Зображення (JPG/PNG, до 2 МБ)</label>
        <input type="file" name="avatar" accept="image/png, image/jpeg">

        <button type="submit">Зберегти</button>
    </form>
</body>
</html>