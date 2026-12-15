<?php

declare(strict_types=1);

namespace App\Helpers;

function filters (array $filters): string
{
    $parametres = array_filter($filters, function($value) 
    {
        return $value !== '';
    });

    return '?' . http_build_query(array_merge(['url' => 'galerie'], $parametres));
}