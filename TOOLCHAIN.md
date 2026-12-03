# Toolchain installation on Windows

This project needs PHP, Composer, and Node.js. No database server is required: the app uses SQLite, which ships with PHP. You do not need XAMPP, Apache, or MySQL.

Use this guide if the tools below are not already installed. When you finish, continue with [README.md](README.md#set-up-on-windows).

## What you need

| Tool     | Version                   | Notes                                                                |
| -------- | ------------------------- | -------------------------------------------------------------------- |
| PHP      | 8.3 or newer (8.5 tested) | `pdo_sqlite` and the extensions listed below must be enabled         |
| Composer | 2.x                       | PHP dependency manager                                               |
| Node.js  | 22.18+ or 24.11+          | npm is installed with Node.js; the build tool rejects older versions |
| Git      | any recent version        | Optional. Only needed to clone; a ZIP download works too             |

## Recommended: Laravel Herd

[Laravel Herd](https://herd.laravel.com/windows) installs and manages PHP and Composer for you on Windows.

1. Download and install Herd.
2. Open Herd and make sure a PHP version 8.3 or newer is selected.
3. Install Node.js separately unless `node -v` already works (see [Node.js](#nodejs) below).
4. Open a new PowerShell window and run the [verification commands](#verify-the-installation).

## Manual installation

### PHP

1. Open <https://windows.php.net/download/>.
2. Download the **x64 ZIP** build (Thread Safe or Non Thread Safe; both work with `php artisan serve`). Choose PHP 8.3 or newer.
3. Extract the ZIP to `C:\php`.
4. In `C:\php`, copy `php.ini-development` to `php.ini`.
5. Open `C:\php\php.ini` in a text editor and make sure these lines are present and not commented out. Remove the leading `;` if needed:

    ```ini
    extension_dir = "ext"

    extension=curl
    extension=fileinfo
    extension=mbstring
    extension=openssl
    extension=pdo_sqlite
    extension=sqlite3
    extension=zip
    ```

    `ctype`, `filter`, `hash`, `json`, `pcre`, `phar`, `reflection`, `session`, and `tokenizer` are built into PHP on Windows and do not need separate lines.

6. Add `C:\php` to your user `Path`:
    - Press `Win`, type **environment variables**, and open **Edit the system environment variables**.
    - Click **Environment Variables**.
    - Under **User variables**, select `Path` and click **Edit**.
    - Click **New**, enter `C:\php`, and click **OK** on each window.
7. Close and reopen PowerShell so the new `Path` is loaded.

### Composer

1. Open <https://getcomposer.org/download/>.
2. Download and run **Composer-Setup.exe**.
3. When the installer asks for `php.exe`, choose `C:\php\php.exe`.
4. Finish the installer and open a new PowerShell window.

If you cannot run the installer, download `composer.phar` to `C:\php`, then create `C:\php\composer.bat` containing:

```bat
@php "%~dp0composer.phar" %*
```

### Node.js

1. Open <https://nodejs.org/en/download>.
2. Download the **LTS** Windows installer. Use Node.js 24.11 or newer, or 22.18 or newer.
3. Run the installer and keep the default options (this includes npm).
4. Open a new PowerShell window.

If you use `nvm-windows`, run:

```powershell
nvm install 24
nvm use 24
```

### Git (optional)

Install Git only if you want to clone the repository:

```powershell
winget install --id Git.Git -e --source winget
```

Without Git, download the repository as a ZIP from GitHub, extract it, and open PowerShell in that folder.

## Verify the installation

Open a **new** PowerShell window and run:

```powershell
php -v
composer -V
node -v
npm -v
```

Then confirm the PHP extensions this project needs:

```powershell
php -r "foreach (['ctype','curl','dom','fileinfo','filter','hash','iconv','json','libxml','mbstring','openssl','pcre','phar','pdo_sqlite','reflection','session','simplexml','sqlite3','tokenizer','xml','xmlwriter','zip'] as `$extension) { echo `$extension, ': ', extension_loaded(`$extension) ? 'OK' : 'MISSING', PHP_EOL; }"
```

Every line should say `OK`. If one says `MISSING`, enable it in `C:\php\php.ini`, save the file, and open a new PowerShell window.

Expected versions:

- `php -v` reports 8.3.x or newer.
- `composer -V` reports Composer 2.x.
- `node -v` reports v22.18+, v24.11+, or v26+.
- `npm -v` reports the npm version bundled with Node.js.

Run `php --ini` if you need to confirm which `php.ini` file PHP is reading.

## Troubleshooting

| Problem                                                            | Fix                                                                                                                                          |
| ------------------------------------------------------------------ | -------------------------------------------------------------------------------------------------------------------------------------------- |
| `php` is not recognized                                            | `C:\php` is missing from `Path`. Add it, then open a new PowerShell window.                                                                  |
| `composer` is not recognized                                       | Re-run Composer-Setup.exe. If you installed `composer.phar` manually, create the `composer.bat` file shown above.                            |
| `node` or `npm` is not recognized                                  | Re-run the Node.js installer and open a new PowerShell window.                                                                               |
| `could not find driver` when running `php artisan`                 | Enable `pdo_sqlite` in `php.ini`, save, and open a new PowerShell window.                                                                    |
| `Class "SQLite3" not found`                                        | Enable `sqlite3` in `php.ini`.                                                                                                               |
| Composer reports `ext-zip` or `ext-openssl` missing                | Enable `zip` and `openssl` in `php.ini`.                                                                                                     |
| `npm run build` reports `Unsupported engine` or `vite-plus` errors | Your Node.js version is too old. Install Node.js 24.11+ (or 22.18+) and run `npm ci` again.                                                  |
| `vp` or `vite` is not recognized                                   | Run `npm ci` in the project folder before `npm run build`.                                                                                   |
| `No application encryption key has been specified`                 | Run `php artisan key:generate` in the project folder.                                                                                        |
| `Unable to locate file in Vite manifest`                           | Run `npm run build` in the project folder.                                                                                                   |
| `php` exits immediately or reports a missing `VCRUNTIME140.dll`    | Install the [Microsoft Visual C++ Redistributable (x64)](https://aka.ms/vs/17/release/vc_redist.x64.exe), then open a new PowerShell window. |
| Composer reports that `zip` and `unzip`/`7z` are missing           | Enable `zip` in `php.ini`, or install [7-Zip](https://7-zip.org/) and make sure `7z` is on your `Path`.                                      |
| File lock or permission errors while installing                    | Pause OneDrive sync or move the project outside OneDrive, then retry.                                                                        |

## Next step

Return to [README.md](README.md#set-up-on-windows) and follow the setup commands.
