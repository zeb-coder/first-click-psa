@echo off
echo ========================================
echo First Click - Hotel Booking System Setup
echo ========================================
echo.

echo [1/9] Installing Composer dependencies...
call composer install
if %errorlevel% neq 0 (
    echo Error: Composer install failed
    pause
    exit /b 1
)
echo.

echo [2/9] Installing NPM dependencies...
call npm install
if %errorlevel% neq 0 (
    echo Error: NPM install failed
    pause
    exit /b 1
)
echo.

echo [3/9] Copying environment file...
if not exist .env (
    copy .env.example .env
    echo .env file created
) else (
    echo .env file already exists, skipping...
)
echo.

echo [4/9] Generating application key...
call php artisan key:generate
echo.

echo [5/9] Creating MySQL database...
C:\xampp\mysql\bin\mysql.exe -u root -e "CREATE DATABASE IF NOT EXISTS firstclick_hotel CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
if %errorlevel% neq 0 (
    echo Warning: Could not create database automatically
    echo Please create database 'firstclick_hotel' manually
    pause
)
echo.

echo [6/9] Running database migrations...
call php artisan migrate
if %errorlevel% neq 0 (
    echo Error: Migration failed
    pause
    exit /b 1
)
echo.

echo [7/9] Seeding database with sample data...
call php artisan db:seed
echo.

echo [8/9] Creating storage link...
call php artisan storage:link
echo.

echo [9/9] Building frontend assets...
call npm run build
echo.

echo ========================================
echo Setup completed successfully!
echo ========================================
echo.
echo Database: firstclick_hotel (MySQL)
echo.
echo You can now start the development server with:
echo   php artisan serve
echo.
echo Default credentials:
echo   Admin: admin@firstclick.com / password
echo   User:  user@firstclick.com / password
echo.
pause
