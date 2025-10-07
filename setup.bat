@echo off
echo Setting up MovieHub Application...
echo.

echo Choose your database setup:
echo 1. MySQL (Recommended for XAMPP)
echo 2. SQLite (Simpler setup)
echo.
set /p choice="Enter your choice (1 or 2): "

if "%choice%"=="1" (
    echo.
    echo Setting up MySQL database...
    call setup-database.bat
    goto :build
) else if "%choice%"=="2" (
    echo.
    echo Setting up SQLite database...
    goto :sqlite
) else (
    echo Invalid choice. Using SQLite as default.
    goto :sqlite
)

:sqlite
echo Creating SQLite database file...
if not exist "database\database.sqlite" (
    echo. > database\database.sqlite
)

echo Installing PHP dependencies...
composer install --no-interaction
if %errorlevel% neq 0 (
    echo Error installing PHP dependencies
    pause
    exit /b 1
)

echo.
echo Installing Node.js dependencies...
npm install
if %errorlevel% neq 0 (
    echo Error installing Node.js dependencies
    pause
    exit /b 1
)

echo.
echo Generating application key...
php artisan key:generate
if %errorlevel% neq 0 (
    echo Error generating application key
    pause
    exit /b 1
)

echo.
echo Running database migrations...
php artisan migrate --force
if %errorlevel% neq 0 (
    echo Error running migrations
    pause
    exit /b 1
)

echo.
echo Seeding database with sample data...
php artisan db:seed --force
if %errorlevel% neq 0 (
    echo Error seeding database
    pause
    exit /b 1
)

:build

echo.
echo Building frontend assets...
npm run build
if %errorlevel% neq 0 (
    echo Error building frontend assets
    pause
    exit /b 1
)

echo.
echo ========================================
echo Setup completed successfully!
echo ========================================
echo.
echo Admin Login Credentials:
echo Username: admin@moviehub.com
echo Password: 123
echo.
echo Regular User Credentials:
echo Username: john@example.com
echo Password: password
echo.
echo To start the application, run:
echo php artisan serve
echo.
echo Then visit: http://localhost:8000
echo.
pause
