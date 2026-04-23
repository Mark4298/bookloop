@echo off
REM BookLoop Laravel Backend Setup Script for Windows

echo.
echo ========================================
echo  BookLoop Laravel Backend Setup
echo ========================================
echo.

REM Navigate to project directory
cd /d "%~dp0"

echo [Step 1] Installing Composer dependencies...
echo.
composer install

echo.
echo [Step 2] Installing Laravel Sanctum (API Authentication)...
echo.
composer require laravel/sanctum

echo.
echo [Step 3] Publishing Sanctum Configuration...
echo.
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"

echo.
echo [Step 4] Running Database Migrations...
echo.
php artisan migrate

echo.
echo [Step 5] Clearing Configuration Cache...
echo.
php artisan config:cache

echo.
echo ========================================
echo   Setup Complete!
echo ========================================
echo.
echo Next Steps:
echo 1. Make sure MySQL server (phpMyAdmin) is running
echo 2. Start the development server: php artisan serve
echo 3. Your API will be at: http://localhost:8000
echo.
echo API Endpoints Documentation:
echo - Read BACKEND_SETUP.md for full API documentation
echo.
pause
