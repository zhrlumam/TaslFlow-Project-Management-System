@echo off
echo ====================================
echo TaskFlow - Run Permission Seeder
echo ====================================
echo.

cd /d "%~dp0"
set PHP_PATH=..\php85\php.exe

if not exist "%PHP_PATH%" (
    echo ERROR: PHP not found at %PHP_PATH%
    echo Please check PHP installation
    pause
    exit /b 1
)

echo Running PermissionSeeder...
echo.
"%PHP_PATH%" artisan db:seed --class=PermissionSeeder

echo.
echo ====================================
echo Seeder completed!
echo ====================================
echo.
pause
