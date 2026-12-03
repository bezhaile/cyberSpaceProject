<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Database\UniqueConstraintViolationException;

final class CreateLabInstructor extends Command
{
    protected $signature = 'academic:data-protection-instructor';

    protected $description = 'Create a local instructor account for the Data Protection Lab';

    public function handle(): int
    {
        if (! app()->environment('local') || config('academic-data-protection.enabled') !== true) {
            $this->error('Enable the lab in the local environment before creating an instructor.');

            return self::FAILURE;
        }

        $email = 'instructor@cyberspace.test';
        $password = bin2hex(random_bytes(24));
        $instructor = new User([
            'name' => 'Lab Instructor',
            'email' => $email,
            'password' => $password,
        ]);
        $instructor->is_lab_instructor = true;
        $instructor->email_verified_at = $instructor->freshTimestamp();

        try {
            $instructor->save();
        } catch (UniqueConstraintViolationException) {
            $this->error('An account already uses '.$email.'. Its password and permissions were preserved.');

            return self::FAILURE;
        }

        $this->info('Instructor account created.');
        $this->line('Email: '.$email);
        $this->line('Password: '.$password);

        return self::SUCCESS;
    }
}
