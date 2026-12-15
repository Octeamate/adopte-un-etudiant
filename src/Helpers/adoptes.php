<?php

declare(strict_types=1);

namespace App\Helpers;

function adoptes(): array
{
    $ids = explode(',', (string) ($_COOKIE['adoptes'] ?? ''));
    $ids = array_map('intval', $ids);

    return array_values(array_unique(array_filter($ids, fn (int $id) => $id > 0)));
}

function est_adopte(int $id): bool
{
    return in_array($id, adoptes(), true);
}

function adopter(int $id): void
{
    $ids   = adoptes();
    $ids[] = $id;
    sauver_adoptes($ids);
}

function retirer_adopte(int $id): void
{
    sauver_adoptes(array_filter(adoptes(), fn (int $x) => $x !== $id));
}

function sauver_adoptes(array $ids): void
{
    $valeur = implode(',', array_unique($ids));

    setcookie('adoptes', $valeur, [
        'expires'  => time() + 60 * 60 * 24 * 30,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);

    $_COOKIE['adoptes'] = $valeur;
}