<?php

declare(strict_types=1);

namespace Tests;

use RuntimeException;

final class InputLoader
{
    public static function puzzle(int $day): string
    {
        return self::read($day, 'input.txt', missingHint: sprintf(
            'Fichier manquant: days/day%02d/input.txt. Exécute: docker compose run --rm php php bin/fetch-input.php %d',
            $day,
            $day,
        ));
    }

    public static function example(int $day): string
    {
        return self::read($day, 'example.txt', missingHint: sprintf(
            'Fichier manquant: days/day%02d/example.txt (exemple de l\'énoncé, à committer).',
            $day,
        ));
    }

    private static function read(int $day, string $filename, string $missingHint): string
    {
        if ($day < 1 || $day > 25) {
            throw new RuntimeException(sprintf('Jour invalide: %d (attendu: 1–25).', $day));
        }

        $path = dirname(__DIR__) . sprintf('/days/day%02d/%s', $day, $filename);

        if (!is_readable($path)) {
            throw new RuntimeException($missingHint);
        }

        $contents = file_get_contents($path);
        if ($contents === false) {
            throw new RuntimeException(sprintf('Impossible de lire: %s', $path));
        }

        return $contents;
    }
}
