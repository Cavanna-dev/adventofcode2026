<?php

declare(strict_types=1);

const DEFAULT_YEAR = 2026;
const AOC_BASE_URL = 'https://adventofcode.com';
const USER_AGENT = 'adventofcode2026-php-fetcher';

/**
 * @param list<string> $argv
 * @return array{day: int, year: int, force: bool}
 */
function parseArgs(array $argv): array
{
    $force = false;
    $positional = [];

    foreach (array_slice($argv, 1) as $arg) {
        if ($arg === '--force') {
            $force = true;
            continue;
        }

        if (str_starts_with($arg, '-')) {
            fwrite(STDERR, "Option inconnue: {$arg}\n");
            fwrite(STDERR, "Usage: php bin/fetch-input.php <day> [year] [--force]\n");
            exit(1);
        }

        $positional[] = $arg;
    }

    if ($positional === []) {
        fwrite(STDERR, "Jour obligatoire manquant.\n");
        fwrite(STDERR, "Usage: php bin/fetch-input.php <day> [year] [--force]\n");
        exit(1);
    }

    if (!ctype_digit($positional[0])) {
        fwrite(STDERR, "Jour invalide: {$positional[0]} (attendu: entier 1–25).\n");
        exit(1);
    }

    $day = (int) $positional[0];
    if ($day < 1 || $day > 25) {
        fwrite(STDERR, "Jour invalide: {$day} (attendu: 1–25).\n");
        exit(1);
    }

    $year = DEFAULT_YEAR;
    if (isset($positional[1])) {
        if (!ctype_digit($positional[1])) {
            fwrite(STDERR, "Année invalide: {$positional[1]}.\n");
            exit(1);
        }
        $year = (int) $positional[1];
        if ($year < 2015) {
            fwrite(STDERR, "Année invalide: {$year}.\n");
            exit(1);
        }
    }

    if (count($positional) > 2) {
        fwrite(STDERR, "Trop d'arguments.\n");
        fwrite(STDERR, "Usage: php bin/fetch-input.php <day> [year] [--force]\n");
        exit(1);
    }

    return ['day' => $day, 'year' => $year, 'force' => $force];
}

/**
 * Charge les variables d'un fichier .env dans l'environnement du process
 * sans écraser les variables déjà définies.
 */
function loadDotEnv(string $path): void
{
    if (!is_readable($path)) {
        return;
    }

    $lines = file($path, FILE_IGNORE_NEW_LINES);
    if ($lines === false) {
        return;
    }

    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#')) {
            continue;
        }

        $eqPos = strpos($line, '=');
        if ($eqPos === false) {
            continue;
        }

        $key = trim(substr($line, 0, $eqPos));
        $value = trim(substr($line, $eqPos + 1));

        if ($key === '') {
            continue;
        }

        if (
            (str_starts_with($value, '"') && str_ends_with($value, '"'))
            || (str_starts_with($value, "'") && str_ends_with($value, "'"))
        ) {
            $value = substr($value, 1, -1);
        }

        if (getenv($key) !== false) {
            continue;
        }

        putenv("{$key}={$value}");
        $_ENV[$key] = $value;
    }
}

/**
 * @return array{body: string, status: int}
 */
function httpGet(string $url, string $session): array
{
    if (!function_exists('curl_init')) {
        fwrite(STDERR, "L'extension PHP curl est requise.\n");
        exit(1);
    }

    $ch = curl_init($url);
    if ($ch === false) {
        fwrite(STDERR, "Impossible d'initialiser curl.\n");
        exit(1);
    }

    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => false,
        CURLOPT_HTTPHEADER => [
            'Cookie: session=' . $session,
            'User-Agent: ' . USER_AGENT,
        ],
    ]);

    $body = curl_exec($ch);
    if ($body === false) {
        $error = curl_error($ch);
        fwrite(STDERR, "Échec de la requête HTTP: {$error}\n");
        exit(1);
    }

    $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);

    return ['body' => $body, 'status' => $status];
}

$projectRoot = dirname(__DIR__);
loadDotEnv($projectRoot . '/.env');

$args = parseArgs($argv);
$day = $args['day'];
$year = $args['year'];
$force = $args['force'];

$session = getenv('AOC_SESSION');
if ($session === false || trim($session) === '') {
    fwrite(STDERR, "Session Advent of Code manquante.\n");
    fwrite(STDERR, "Définis AOC_SESSION dans un fichier .env (voir .env.example) ou dans l'environnement.\n");
    exit(1);
}
$session = trim($session);

$dayPadded = sprintf('%02d', $day);
$dayDir = $projectRoot . '/days/day' . $dayPadded;
$outputPath = $dayDir . '/input.txt';

if (file_exists($outputPath) && !$force) {
    fwrite(STDERR, "Le fichier existe déjà: {$outputPath}\n");
    fwrite(STDERR, "Utilise --force pour l'écraser.\n");
    exit(1);
}

$url = AOC_BASE_URL . "/{$year}/day/{$day}/input";
$result = httpGet($url, $session);
$status = $result['status'];
$body = $result['body'];

if ($status === 404) {
    fwrite(STDERR, "Jour pas encore disponible (HTTP 404): année {$year}, jour {$day}.\n");
    exit(1);
}

if ($status === 400 || $status === 401 || $status === 403 || $status === 500) {
    $lower = strtolower($body);
    if (
        str_contains($lower, 'session')
        || str_contains($lower, 'log in')
        || $status === 401
        || $status === 403
    ) {
        fwrite(STDERR, "Session manquante ou expirée (HTTP {$status}).\n");
        fwrite(STDERR, "Mets à jour AOC_SESSION dans .env avec un cookie session valide depuis adventofcode.com.\n");
        exit(1);
    }
}

if ($status !== 200) {
    fwrite(STDERR, "Réponse HTTP inattendue: {$status}.\n");
    exit(1);
}

$lowerBody = strtolower($body);
if (
    str_contains($lowerBody, 'please log in')
    || (str_contains($lowerBody, 'log in') && str_contains($lowerBody, 'puzzle inputs'))
) {
    fwrite(STDERR, "Session manquante ou expirée (contenu HTML de login reçu).\n");
    fwrite(STDERR, "Mets à jour AOC_SESSION dans .env avec un cookie session valide depuis adventofcode.com.\n");
    exit(1);
}

if (!is_dir($dayDir) && !mkdir($dayDir, 0775, true) && !is_dir($dayDir)) {
    fwrite(STDERR, "Impossible de créer le dossier: {$dayDir}\n");
    exit(1);
}

if (file_put_contents($outputPath, $body) === false) {
    fwrite(STDERR, "Impossible d'écrire le fichier: {$outputPath}\n");
    exit(1);
}

$lineCount = substr_count($body, "\n");
if ($body !== '' && !str_ends_with($body, "\n")) {
    $lineCount++;
}

$relativePath = 'days/day' . $dayPadded . '/input.txt';
echo "Input écrit: {$relativePath} ({$lineCount} ligne(s), année {$year}, jour {$day}).\n";
exit(0);
