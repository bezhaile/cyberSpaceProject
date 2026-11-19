# Cyberspace Data Protection Lab

This Laravel project demonstrates masking, obfuscation, anonymization, and tokenization using 50 fictional customers and 100 linked transfers.

See [How the lab works](LAB-GUIDE.md) for a quick explanation of all four features and what to show during the demo.

## Set up on Windows

Install PHP 8.5 with PDO SQLite enabled, Composer, Node.js, and npm. Clone the repository and run these commands from the project folder in PowerShell.

```powershell
composer install
if (-not (Test-Path .env)) { Copy-Item .env.example .env }
if (-not (Test-Path database/database.sqlite)) {
    New-Item -ItemType File database/database.sqlite | Out-Null
}
```

In `.env`, set `APP_ENV=local`, `APP_URL=http://127.0.0.1:8080`, `DB_CONNECTION=sqlite`, and `ACADEMIC_DATA_PROTECTION_ENABLED=true`. If `APP_KEY` is blank, run `php artisan key:generate` once. Then run the following commands.

```powershell
php artisan config:clear
php artisan migrate
npm ci
npm run build
php artisan academic:data-protection-seed
```

The migrations create the Laravel user and session tables. The lab seed command creates the fictional dataset in `storage/app/private/academic-data-protection.sqlite`. Both SQLite files are ignored by Git.

## Create the instructor account and sign in

```powershell
php artisan academic:data-protection-instructor
php artisan serve --host=127.0.0.1 --port=8080
```

1. Run the account command once per local database. It creates `instructor@cyberspace.test` and prints a randomly generated password once. Save it somewhere private. Running the command again preserves the existing account and password.
2. Open [the Data Protection Lab](http://127.0.0.1:8080/academic/data-protection). The app redirects you to its regular login page.
3. Sign in using the instructor email and generated password. The app returns you to the lab. Use the **Tokenization** workbench to resolve a token back to its fictional account identifier.

Regular accounts created through the app's registration page have viewer access. To try both roles, use separate browser profiles or sign out from the app dashboard before switching accounts. Each teammate can generate their own instructor password on their own machine.

## Run the lab tests

```powershell
php artisan test --filter=AcademicDataProtectionTest
```
