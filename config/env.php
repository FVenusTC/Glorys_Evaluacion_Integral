<?php

// Compatibilidad con PHP 8.0
if (!function_exists('array_is_list')) {
    function array_is_list(array $array): bool {
        $index = 0;

        foreach ($array as $key => $value) {
            if ($key !== $index) {
                return false;
            }

            $index++;
        }

        return true;
    }
}

// Cargar las variables del archivo .env
$path = dirname(__DIR__) . '/.env';

if (is_file($path)) {
    foreach (file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {

        $line = trim($line);

        if ($line === '' || str_starts_with($line, '#')) {
            continue;
        }

        $parts = explode('=', $line, 2);

        if (count($parts) === 2 && !getenv(trim($parts[0]))) {
            putenv(trim($parts[0]) . '=' . trim($parts[1]));
        }
    }
}