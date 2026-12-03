<?php

namespace App\Academic\DataProtection;

final class Anonymization
{
    /**
     * @param  array<string, mixed>  $row
     * @return array{month: string, currency: string, amount_band: string}
     */
    public function generalize(array $row, int $bandWidth = 100): array
    {
        $amountCents = (int) $row['amount_cents'];
        $occurredOn = (string) $row['occurred_on'];
        $currency = (string) $row['currency'];

        $lower = intdiv($amountCents, $bandWidth * 100) * $bandWidth;

        return [
            'month' => substr($occurredOn, 0, 7),
            'currency' => $currency,
            'amount_band' => $lower.'-'.($lower + $bandWidth - 1),
        ];
    }

    /**
     * @param  array<int, array<string, mixed>>  $rows
     * @return list<array{month: string, currency: string, amount_band: string, count: int}>
     */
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
