<?php

namespace App\Academic\DataProtection;

final class Masking
{
    public function apply(string $value, bool $partial): string
    {
        return $partial && strlen($value) > 4
            ? str_repeat('*', strlen($value) - 4).substr($value, -4)
            : str_repeat('*', strlen($value));
    }

    public function preview(string $field, string $value, bool $partial): string
    {
        if (! $partial) {
            return $this->apply($value, false);
        }

        return match ($field) {
            'email' => preg_replace('/^([^@])[^@]*(@.+)$/D', '$1***$2', $value) ?? '***',
            'phone' => preg_replace('/[0-9](?=(?:[^0-9]*[0-9]){4})/', '*', $value) ?? '***',
            'full_name' => preg_replace('/\b([A-Za-z])[A-Za-z]+/', '$1***', $value) ?? '***',
            default => $this->apply($value, true),
        };
    }
}
