<?php

declare(strict_types=1);

namespace App\Helpers;

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . csrf_token() . '">';
}

function csrf_check(): bool
{
    $envoye = $_POST['csrf'] ?? '';
    return is_string($envoye) && hash_equals($_SESSION['csrf'] ?? '', $envoye);
}

function redirect(string $url): never
{
    header('Location: ' . $url);
    exit;
}