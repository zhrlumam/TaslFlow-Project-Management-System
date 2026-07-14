@echo off
echo ========================================
echo TASKFLOW PERMISSION DEBUG TEST
echo ========================================
echo.

cd /d "%~dp0"

echo Step 1: Clearing all caches...
"e:\Webserver\xampp\htdocs\Project Management System\php85\php.exe" artisan optimize:clear
echo.

echo Step 2: Resetting permission cache...
"e:\Webserver\xampp\htdocs\Project Management System\php85\php.exe" artisan permission:cache-reset
echo.

echo Step 3: Running permission debug script...
echo.
"e:\Webserver\xampp\htdocs\Project Management System\php85\php.exe" test-permission-debug.php
echo.

echo ========================================
echo TEST COMPLETE
echo ========================================
echo.
echo Next steps:
echo 1. If all tests pass (green checkmarks):
echo    - Logout from application
echo    - Clear browser cache
echo    - Login again with: admin@taskflow.com / password
echo.
echo 2. If tests fail:
echo    - Make sure XAMPP MySQL is running
echo    - Check AUDIT-VIEW-PERMISSION-FIX.md for solutions
echo.
pause
