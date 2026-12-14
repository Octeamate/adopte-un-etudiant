<?php

declare(strict_types=1);

namespace App\Helpers;

function upload_image(string $champ): string|false|null
{
    $fichier = $_FILES[$champ] ?? null;

    if ($fichier === null || $fichier['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if ($fichier['error'] !== UPLOAD_ERR_OK || $fichier['size'] > 2 * 1024 * 1024) {
        return false;
    }

    $infos = @getimagesize($fichier['tmp_name']);
    $types = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    $extension = $infos ? ($types[$infos['mime']] ?? null) : null;

    if ($extension === null) {
        return false;
    }

    $chemin = 'uploads/' . bin2hex(random_bytes(8)) . '.' . $extension;
    move_uploaded_file($fichier['tmp_name'], __DIR__ . '/../../public/' . $chemin);

    return $chemin;
}