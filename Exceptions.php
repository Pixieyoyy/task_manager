<?php
declare(strict_types=1);

class TaskManagerException extends RuntimeException {}

class ValidationException extends TaskManagerException
{
    public function __construct(private array $errors)
    {
        parent::__construct('Помилка валідації');
    }

    public function getErrors(): array
    {
        return $this->errors;
    }
}

class TaskNotFoundException extends TaskManagerException
{
    public function __construct(int $id)
    {
        parent::__construct("Завдання з id {$id} не знайдено");
    }
}