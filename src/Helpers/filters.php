<?php

declare(strict_types=1);

namespace App\Helpers;

function filters (array $filters): string
{
    $parametres = array_filter($filters, function($value) 
    {
        return $value !== '';
    });

    return 'index.php?' . http_build_query(array_merge(['page' => 'galerie'], $parametres));
}