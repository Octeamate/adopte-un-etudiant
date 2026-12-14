<?php

declare(strict_types=1);

namespace App\Helpers;

use App\Models\User;

function is_logged_in(): bool
{
    return isset($_SESSION['user_id']);
}

function user_id(): ?int
{
    return $_SESSION['user_id'] ?? null;
}

function login_user(User $user): void
{
    session_regenerate_id(true);
    $_SESSION['user_id']  = $user->getId();
    $_SESSION['user_nom'] = $user->getNom();
    $_SESSION['user_role'] = $user->getRole();
}

function logout_user(): void
{
    unset($_SESSION['user_id'], $_SESSION['user_nom'], $_SESSION['user_role']);
    session_regenerate_id(true);
}


function require_login(): void
{
    if (!is_logged_in()) {
        $_SESSION['apres_login'] = $_SERVER['REQUEST_URI']; 
    }
}