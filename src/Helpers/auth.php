<?php

declare(strict_types=1);
use function App\Helpers\redirect;

function student_id(): ?int
{
    return $_SESSION['student_id'] ?? null;
}

function login_student(int $id): void
{
    session_regenerate_id(true);
    $_SESSION['student_id'] = $id;
}

function logout_student(): void
{
    $_SESSION = [];
    session_regenerate_id(true);
}

function require_login(): int
{
    return student_id() ?? redirect('?page=login');
}