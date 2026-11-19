<?php

namespace App\Academic\DataProtection;

final class Anonymization
{
    public function generalize(array $row, int $bandWidth = 100): array
    {
        $lower = intdiv($row['amount_cents'], $bandWidth * 100) * $bandWidth;

        return [
            'month' => substr($row['occurred_on'], 0, 7),
            'currency' => $row['currency'],
            'amount_band' => $lower.'-'.($lower + $bandWidth - 1),
        ];
    }

    public function aggregate(array $rows, int $minimum = 5, int $bandWidth = 100): array
    {
        $groups = [];
        foreach ($rows as $row) {
            $group = $this->generalize($row, $bandWidth);
            $key = implode('|', $group);
            $groups[$key] ??= $group + ['count' => 0];
            $groups[$key]['count']++;
        }

        return array_values(array_filter($groups, fn (array $group) => $group['count'] >= $minimum));
    }
}
