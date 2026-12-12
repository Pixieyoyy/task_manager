# Лабораторна робота №8

**Тема:** Завантаження файлів.  
**Мета:** Навчитись обробляти файли, які надсилає користувач, розуміти структуру масиву $_FILES.

## Фрагмент обробника файлів

```php
if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
    $file = $_FILES['avatar'];
    $maxSize = 2 * 1024 * 1024;

    if ($file['size'] > $maxSize) {
        $errors[] = "Файл завеликий! Максимум 2 МБ.";
    }

    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($extension, ['jpg', 'jpeg', 'png'])) {
        $errors[] = "Дозволені лише файли JPG та PNG.";
    }
}

if (empty($errors) && isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
    if (!is_dir('uploads')) {
        mkdir('uploads', 0755, true);
    }
    move_uploaded_file($_FILES['avatar']['tmp_name'], 'uploads/' . basename($_FILES['avatar']['name']));
}

Відповіді на контрольні запитання
Що таке enctype="multipart/form-data"

Це атрибут форми, який дозволяє передавати бінарні дані (файли). Без нього браузер надсилає лише текст, а файл ігнорується.
Ключі в $_FILES

name, type, tmp_name, error, size.

tmp_name — тимчасовий шлях до файлу на сервері, куди PHP його спочатку завантажує.
Чому файли спочатку в tmp

Для безпеки. Сервер спочатку перевіряє файл у тимчасовій папці, і тільки після валідації переміщує його в постійне місце. Це захищає від прямого доступу до непровірених файлів.
Навіщо move_uploaded_file()

Вона перевіряє, що файл дійсно був завантажений через HTTP-запит, і безпечно переміщує його. Звичайна copy() не робить цієї перевірки і може бути небезпечною.
Загрози без перевірки розширення

Користувач може завантажити PHP-скрипт (.php), і якщо сервер його виконає — це призведе до повного злому сайту (Remote Code Execution).