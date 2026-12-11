<?php

declare(strict_types=1);

namespace Tests\Day01;

use App\Day01\Solution;
use PHPUnit\Framework\TestCase;
use Tests\InputLoader;

final class SolutionTest extends TestCase
{
    public function testPart1MultipliesTheThreeMostCommonIdsFromExample(): void
    {
        // Arrange
        $input = InputLoader::example(1);
        $solution = new Solution();

        // Act
        $result = $solution->part1($input);

        // Assert
        self::assertSame(186276, $result);
    }

    public function testPart1RunsAgainstPuzzleInput(): void
    {
        // Arrange
        $input = InputLoader::puzzle(1);
        $solution = new Solution();

        // Act
        $result = $solution->part1($input);

        // Assert
        self::assertSame(51261734, $result);
    }
}
