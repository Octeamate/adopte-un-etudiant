<?php

declare(strict_types=1);
namespace App\Helpers;

function render(string $view, array $donnees = [], int $code = 200): void
{
    http_response_code($code);
    extract($donnees);

    ob_start();
    require __DIR__ . '/../Views/' . $view . '.php';
    $content = ob_get_clean();
    require __DIR__ . '/../Views/layout.php';
}