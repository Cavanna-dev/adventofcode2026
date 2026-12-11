<?php

declare(strict_types=1);

namespace App\Day01;

final class Solution
{
    public function part1(string $input): int
    {
        $counts = $this->countIds($input);
        arsort($counts);

        $topIds = array_slice(array_keys($counts), 0, 3);

        return (int) array_product($topIds);
    }

    public function part2(string $input): int
    {
        unset($input);

        return 0;
    }

    /**
     * @return array<int, int>
     */
    private function countIds(string $input): array
    {
        $lines = preg_split("/\r\n|\n|\r/", $input) ?: [];
        $counts = [];

        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }

            $id = (int) $line;
            $counts[$id] = ($counts[$id] ?? 0) + 1;
        }

        return $counts;
    }
}
