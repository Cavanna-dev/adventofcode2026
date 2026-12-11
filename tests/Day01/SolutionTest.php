<?php

declare(strict_types=1);

namespace Tests\Day01;

use App\Day01\Solution;
use PHPUnit\Framework\TestCase;

final class SolutionTest extends TestCase
{
    public function testPart1MultipliesTheThreeMostCommonIdsFromExample(): void
    {
        // Arrange
        $input = <<<'TXT'
57
57
55
57
76
78
57
45
43
78
43
76
43
78
57
45
57
76
43
43
76
TXT;
        $solution = new Solution();

        // Act
        $result = $solution->part1($input);

        // Assert
        self::assertSame(186276, $result);
    }
}
