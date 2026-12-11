<?php

declare(strict_types=1);

require dirname(__DIR__, 2) . '/vendor/autoload.php';

use App\Day01\Solution;

$inputPath = __DIR__ . '/input.txt';

if (!is_readable($inputPath)) {
    fwrite(STDERR, "Cannot read input file: {$inputPath}\n");
    exit(1);
}

$raw = file_get_contents($inputPath);
if ($raw === false) {
    fwrite(STDERR, "Failed to read input file: {$inputPath}\n");
    exit(1);
}

$solution = new Solution();
$part1 = $solution->part1($raw);
$part2 = $solution->part2($raw);

echo "Part 1: {$part1}\n";
echo "Part 2: {$part2}\n";
