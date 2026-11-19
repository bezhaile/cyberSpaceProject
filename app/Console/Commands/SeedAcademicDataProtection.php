<?php

namespace App\Console\Commands;

use App\Academic\DataProtection\LabDataset;
use App\Academic\DataProtection\Tokenization;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

final class SeedAcademicDataProtection extends Command
{
    protected $signature = 'academic:data-protection-seed';

    protected $description = 'Initialize the isolated synthetic financial dataset';

    public function handle(LabDataset $dataset, Tokenization $tokens): int
    {
        if (! app()->environment('local') || config('academic-data-protection.enabled') !== true) {
            $this->error('Enable the lab in the local environment before seeding.');

            return self::FAILURE;
        }

        File::ensureDirectoryExists(dirname($dataset->path()), 0700);
        $dataset->seed($dataset->open(), $tokens);
        $this->info('Synthetic dataset ready.');

        return self::SUCCESS;
    }
}
