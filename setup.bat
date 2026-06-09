@echo off
echo === TON Music Setup ===
echo.

:: Map drive to avoid Cyrillic path issues
subst T: "%~dp0..\..\..\.." 2>nul
set PHP=T:\modules\php\PHP_8.1\php.exe
set PROJECT=T:\domains\localhost\f1

echo [1/4] Generating app key...
%PHP% -d extension_dir="T:\modules\php\PHP_8.1\ext" artisan key:generate

echo.
echo [2/4] Running migrations...
%PHP% artisan migrate --seed --force

echo.
echo [3/4] Creating storage link...
%PHP% artisan storage:link

echo.
echo [4/4] Starting server...
echo App available at: http://localhost:8000
echo.
echo Login: admin@ton.music / password
echo.
start "" http://localhost:8000
%PHP% artisan serve --port=8000

pause
