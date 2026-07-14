@echo off
cls
echo ╔══════════════════════════════════════════════════════════════╗
echo ║          FINAL FIX - AUDIT TRAIL PERMISSION                 ║
echo ╚══════════════════════════════════════════════════════════════╝
echo.
echo This will fix Administrator access to Audit Trail
echo by ensuring permission is properly assigned.
echo.
echo Make sure XAMPP MySQL is RUNNING!
echo.
pause
echo.

cd /d "%~dp0"

"e:\Webserver\xampp\htdocs\Project Management System\php85\php.exe" FINAL-FIX-PERMISSION.php

echo.
echo ╔══════════════════════════════════════════════════════════════╗
echo ║                     NEXT STEPS                               ║
echo ╚══════════════════════════════════════════════════════════════╝
echo.
echo If the script shows SUCCESS:
echo   1. Logout from application (if logged in)
echo   2. Close ALL browser windows
echo   3. Open browser
echo   4. Clear cache: Ctrl+Shift+Delete → All time
echo   5. Login: admin@taskflow.com / password
echo   6. Go to: Reports → Audit Trail
echo.
echo If still 403:
echo   - Use Incognito/Private window
echo   - Try different browser
echo.
pause
