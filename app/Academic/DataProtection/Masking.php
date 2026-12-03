<?php

namespace App\Academic\DataProtection;

final class Masking
{
    public function apply(string $value, bool $partial): string
    {
        return $partial && mb_strlen($value) > 4
            ? str_repeat('*', mb_strlen($value) - 4).mb_substr($value, -4)
            : str_repeat('*', mb_strlen($value));
    }

    public function preview(string $field, string $value, bool $partial): string
    {
        if (! $partial) {
            return $this->apply($value, false);
        }

        return match ($field) {
            'email' => preg_replace('/^([^@])[^@]*(@.+)$/uD', '$1***$2', $value) ?? '***',
            'phone' => preg_replace('/[0-9](?=(?:[^0-9]*[0-9]){4})/', '*', $value) ?? '***',
            'full_name' => preg_replace_callback('/\p{L}[\p{L}\p{M}]*/u', fn (array $match): string => mb_substr($match[0], 0, 1).str_repeat('*', mb_strlen($match[0]) - 1), $value) ?? '***',
            default => $this->apply($value, true),
        };
    }
}
