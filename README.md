# Cyberspace Data Protection Lab

This Laravel project demonstrates masking, obfuscation, anonymization, and tokenization using 50 fictional customers and 100 linked transfers.

See [How the lab works](LAB-GUIDE.md) for a quick explanation of all four features and what to show during the demo.

## Set up on Windows

Install PHP 8.3 or newer (8.5 recommended) with PDO SQLite enabled, Composer, and Node.js 22.18+ or 24.11+. See [Toolchain installation](TOOLCHAIN.md) for step-by-step Windows instructions and troubleshooting. Clone the repository and run these commands from the project folder in PowerShell.

```powershell
composer install
if (-not (Test-Path .env)) { Copy-Item .env.example .env }
if (-not (Test-Path database/database.sqlite)) {
    New-Item -ItemType File database/database.sqlite | Out-Null
}
```

In `.env`, confirm `APP_ENV=local`, `APP_URL=http://localhost:8000`, `DB_CONNECTION=sqlite`, and `ACADEMIC_DATA_PROTECTION_ENABLED=true`. If `APP_KEY` is blank, run `php artisan key:generate` once. Then run the following commands.

```powershell
php artisan config:clear
php artisan migrate
npm ci
php artisan academic:data-protection-seed
```

`npm ci` installs the frontend dependencies. You do not need to run `npm run build` when you use `composer run dev`.

The migrations create the Laravel user and session tables. The lab seed command creates the fictional dataset in `storage/app/private/academic-data-protection.sqlite`. Both SQLite files are ignored by Git.

## Create the instructor account and start the app

Run the account command once per local database:

```powershell
php artisan academic:data-protection-instructor
```

It creates `instructor@cyberspace.test` and prints a randomly generated password once. Save it somewhere private. Running the command again preserves the existing account and password.

Start the app with one of these options. Use one option at a time; both serve the app at `http://127.0.0.1:8000`. Keep the terminal open while you use the lab.

**Option A: development server (recommended)**

```powershell
composer run dev
```

This starts the PHP server, the queue listener, and the Vite dev server together. You do not need to run `npm run build` first. Press `Ctrl+C` to stop it.

**Option B: built assets**

```powershell
npm run build
php artisan serve
```

After the app starts, open [the Data Protection Lab](http://127.0.0.1:8000/academic/data-protection). The app redirects you to its regular login page.

Sign in using the instructor email and generated password. The app returns you to the lab. Use the **Tokenization** workbench to resolve a token back to its fictional account identifier.

Regular accounts created through the app's registration page have viewer access. To try both roles, use separate browser profiles or sign out from the app dashboard before switching accounts. Each teammate can generate their own instructor password on their own machine.

## Run the lab tests

```powershell
php artisan test --filter=AcademicDataProtectionTest
```
