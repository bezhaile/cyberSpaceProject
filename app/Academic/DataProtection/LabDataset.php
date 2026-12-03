<?php

namespace App\Academic\DataProtection;

use PDO;

final class LabDataset
{
    public function path(): string
    {
        return storage_path('app/private/academic-data-protection.sqlite');
    }

    public function open(): PDO
    {
        $db = new PDO('sqlite:'.$this->path());
        $db->exec('PRAGMA busy_timeout = 5000');
        $db->exec('PRAGMA foreign_keys = ON');

        return $db;
    }

    public function seed(PDO $db, Tokenization $tokens): void
    {
        $db->exec('BEGIN IMMEDIATE');
        try {
            $db->exec('CREATE TABLE IF NOT EXISTS customers (id INTEGER PRIMARY KEY, full_name TEXT, email TEXT, phone TEXT, account TEXT UNIQUE)');
            $db->exec('CREATE TABLE IF NOT EXISTS token_vault (token TEXT PRIMARY KEY, account TEXT NOT NULL UNIQUE REFERENCES customers(account))');
            $db->exec('CREATE TABLE IF NOT EXISTS transactions (reference TEXT PRIMARY KEY, token TEXT NOT NULL REFERENCES token_vault(token), amount_cents INTEGER, currency TEXT, occurred_on TEXT, status TEXT)');

            $customerCount = $db->query('SELECT COUNT(*) FROM customers');
            if ($customerCount === false) {
                throw new \RuntimeException('Unable to count lab customers.');
            }

            if ((int) $customerCount->fetchColumn() === 0) {
                $customer = $db->prepare('INSERT INTO customers VALUES (?, ?, ?, ?, ?)');
                $transfer = $db->prepare('INSERT INTO transactions VALUES (?, ?, ?, ?, ?, ?)');
                for ($id = 1; $id <= 50; $id++) {
                    $account = sprintf('LAB-ACCOUNT-%04d', $id);
                    $customer->execute([$id, 'Demo Customer '.$id, "customer{$id}@example.invalid", sprintf('+1-416-555-%04d', 100 + $id), $account]);
                    $token = $tokens->issue($db, $account);
                    for ($sequence = 1; $sequence <= 2; $sequence++) {
                        $transfer->execute([
                            sprintf('LAB-TXN-%03d-%d', $id, $sequence),
                            $token,
                            10000 + ($id % 3) * 10000 + $id * 37,
                            $sequence === 1 ? 'CAD' : 'USD',
                            sprintf('2026-01-%02d', $id % 28 + 1),
                            $id % 7 === 0 ? 'pending' : 'completed',
                        ]);
                    }
                }
            }
            $db->exec('COMMIT');
        } catch (\Throwable $exception) {
            $db->exec('ROLLBACK');

            throw $exception;
        }
    }
}
