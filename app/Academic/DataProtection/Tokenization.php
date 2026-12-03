<?php

namespace App\Academic\DataProtection;

use PDO;

final class Tokenization
{
    public function issue(PDO $db, string $account): string
    {
        $token = bin2hex(random_bytes(32));
        $db->prepare('INSERT INTO token_vault VALUES (?, ?)')->execute([$token, $account]);

        return $token;
    }

    public function resolve(PDO $db, string $token): ?string
    {
        $query = $db->prepare('SELECT account FROM token_vault WHERE token = ?');
        $query->execute([$token]);
        $account = $query->fetchColumn();

        return $account === false || $account === null ? null : (string) $account;
    }
}
