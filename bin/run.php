<?php

declare(strict_types=1);

require dirname(__DIR__) . '/vendor/autoload.php';

/**
 * @param list<string> $argv
 * @return array{day: int, part: int}
 */
function parseRunArgs(array $argv): array
{
    if (!isset($argv[1], $argv[2])) {
        fwrite(STDERR, "Usage: php bin/run.php <day> <part>\n");
        fwrite(STDERR, "Exemple: php bin/run.php 1 1\n");
        exit(1);
    }

    if (!ctype_digit($argv[1]) || !ctype_digit($argv[2])) {
        fwrite(STDERR, "Jour et partie doivent être des entiers.\n");
        exit(1);
    }

    $day = (int) $argv[1];
    $part = (int) $argv[2];

    if ($day < 1 || $day > 25) {
        fwrite(STDERR, "Jour invalide: {$day} (attendu: 1–25).\n");
        exit(1);
    }

    if ($part !== 1 && $part !== 2) {
        fwrite(STDERR, "Partie invalide: {$part} (attendu: 1 ou 2).\n");
        exit(1);
    }

    return ['day' => $day, 'part' => $part];
}

$args = parseRunArgs($argv);
$day = $args['day'];
$part = $args['part'];
$dayPadded = sprintf('%02d', $day);
$class = 'App\\Day' . $dayPadded . '\\Solution';

if (!class_exists($class)) {
    fwrite(STDERR, "Solution introuvable pour le jour {$day} ({$class}).\n");
    fwrite(STDERR, "Crée le squelette avec: make new day={$day}\n");
    exit(1);
}

$inputPath = dirname(__DIR__) . "/days/day{$dayPadded}/input.txt";
if (!is_readable($inputPath)) {
    fwrite(STDERR, "Input manquant: days/day{$dayPadded}/input.txt\n");
    fwrite(STDERR, "Récupère-le avec: make fetch day={$day}\n");
    exit(1);
}

$input = file_get_contents($inputPath);
if ($input === false) {
    fwrite(STDERR, "Impossible de lire: {$inputPath}\n");
    exit(1);
}

$solution = new $class();
$method = $part === 1 ? 'part1' : 'part2';

if (!method_exists($solution, $method)) {
    fwrite(STDERR, "Méthode {$method}() absente sur {$class}.\n");
    exit(1);
}

$result = $solution->{$method}($input);
echo "Day {$day} part {$part}: {$result}\n";
exit(0);
