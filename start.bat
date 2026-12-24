@echo off
setlocal EnableExtensions
cd /d "%~dp0"

set "PHP=%CD%\.tools\php\php.exe"
if not exist "%PHP%" (
    where php >nul 2>nul
    if errorlevel 1 (
        echo PHP 8.2 or newer was not found. Install PHP or provide .tools\php\php.exe.
        pause
        exit /b 1
    )
    set "PHP=php"
)

"%PHP%" -r "exit(version_compare(PHP_VERSION, '8.2.0', '<') ? 1 : 0);" >nul 2>nul
if errorlevel 1 (
    echo PHP 8.2 or newer is required.
    pause
    exit /b 1
)

if not exist ".env" (
    copy ".env.example" ".env" >nul
    if errorlevel 1 goto failed
)

if not exist "database" (
    mkdir "database" >nul
    if errorlevel 1 goto failed
)

if not exist "database\database.sqlite" (
    type nul > "database\database.sqlite"
    if errorlevel 1 goto failed
)

if not exist "vendor\autoload.php" (
    if exist ".tools\composer.phar" (
        "%PHP%" ".tools\composer.phar" install --no-interaction --prefer-dist
    ) else (
        where composer >nul 2>nul
        if errorlevel 1 (
            echo Composer was not found. Install Composer or provide .tools\composer.phar.
            pause
            exit /b 1
        )
        composer install --no-interaction --prefer-dist
    )
    if errorlevel 1 goto failed
)

findstr /R /C:"^APP_KEY=$" ".env" >nul
if not errorlevel 1 (
    "%PHP%" artisan key:generate --force
    if errorlevel 1 goto failed
)

"%PHP%" artisan migrate --seed --force
if errorlevel 1 goto failed

if not exist "public\storage" (
    "%PHP%" artisan storage:link
    if errorlevel 1 goto failed
)

echo.
echo MarketHub is starting at http://127.0.0.1:8000
echo Press Ctrl+C to stop the server.
"%PHP%" artisan serve --host=127.0.0.1 --port=8000
exit /b %errorlevel%

:failed
echo.
echo Startup failed. Review the error above, then try again.
pause
exit /b 1
