<?php

namespace App\Academic\DataProtection;

final class Obfuscation
{
    public function apply(string $value): string
    {
        return str_rot13($value);
    }
}
