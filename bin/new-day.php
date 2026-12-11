<?php

declare(strict_types=1);

if (!isset($argv[1]) || !ctype_digit($argv[1])) {
    fwrite(STDERR, "Usage: php bin/new-day.php <day>\n");
    exit(1);
}

$day = (int) $argv[1];
if ($day < 1 || $day > 25) {
    fwrite(STDERR, "Jour invalide: {$day} (attendu: 1–25).\n");
    exit(1);
}

$padded = sprintf('%02d', $day);
$root = dirname(__DIR__);
$srcPath = "{$root}/src/Day{$padded}/Solution.php";
$testPath = "{$root}/tests/Day{$padded}/SolutionTest.php";
$dayDir = "{$root}/days/day{$padded}";
$examplePath = "{$dayDir}/example.txt";

if (file_exists($srcPath) || file_exists($testPath)) {
    fwrite(STDERR, "Le jour {$day} existe déjà.\n");
    exit(1);
}

$solution = <<<PHP
<?php

declare(strict_types=1);

namespace App\\Day{$padded};

final class Solution
{
    public function part1(string \$input): int
    {
        unset(\$input);

        return 0;
    }

    public function part2(string \$input): int
    {
        unset(\$input);

        return 0;
    }
}

PHP;

$test = <<<PHP
<?php

declare(strict_types=1);

namespace Tests\\Day{$padded};

use App\\Day{$padded}\\Solution;
use PHPUnit\\Framework\\TestCase;
use Tests\\InputLoader;

final class SolutionTest extends TestCase
{
    public function testPart1Placeholder(): void
    {
        // Arrange
        \$input = InputLoader::example({$day});
        \$solution = new Solution();

        // Act
        \$result = \$solution->part1(\$input);

        // Assert
        self::assertSame(0, \$result);
    }
}

PHP;

foreach ([$srcPath, $testPath] as $path) {
    $dir = dirname($path);
    if (!is_dir($dir) && !mkdir($dir, 0775, true) && !is_dir($dir)) {
        fwrite(STDERR, "Impossible de créer: {$dir}\n");
        exit(1);
    }
}

if (!is_dir($dayDir) && !mkdir($dayDir, 0775, true) && !is_dir($dayDir)) {
    fwrite(STDERR, "Impossible de créer: {$dayDir}\n");
    exit(1);
}

if (file_put_contents($srcPath, $solution) === false
    || file_put_contents($testPath, $test) === false
    || file_put_contents($examplePath, '') === false
) {
    fwrite(STDERR, "Impossible d'écrire les fichiers du jour {$day}.\n");
    exit(1);
}

echo "Créé: src/Day{$padded}/Solution.php, tests/Day{$padded}/SolutionTest.php, days/day{$padded}/example.txt\n";
exit(0);
