<?php

declare(strict_types=1);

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

$lines = preg_split("/\r\n|\n|\r/", $raw) ?: [];
$lines = array_values(array_filter($lines, static fn(string $line): bool => $line !== ''));

// Part 1
$part1 = 0;

// Part 2
$part2 = 0;

echo "Part 1: {$part1}\n";
echo "Part 2: {$part2}\n";
