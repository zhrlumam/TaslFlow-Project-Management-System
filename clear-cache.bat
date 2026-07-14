@echo off
echo ====================================
echo TaskFlow - Clear All Caches
echo ====================================
echo.

cd /d "%~dp0"
set PHP_PATH=..\php85\php.exe

if not exist "%PHP_PATH%" (
    echo ERROR: PHP not found at %PHP_PATH%
    pause
    exit /b 1
)

echo Clearing optimize cache...
"%PHP_PATH%" artisan optimize:clear

echo Clearing config cache...
"%PHP_PATH%" artisan config:clear

echo Clearing route cache...
"%PHP_PATH%" artisan route:clear

echo Clearing view cache...
"%PHP_PATH%" artisan view:clear

echo Clearing cache...
"%PHP_PATH%" artisan cache:clear

echo.
echo ====================================
echo All caches cleared!
echo ====================================
echo.
pause
