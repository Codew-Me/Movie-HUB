@echo off
echo ========================================
echo MovieHub Simple Setup
echo ========================================
echo.

echo This setup will use SQLite (no MySQL needed)
echo and skip some complex dependencies.
echo.

echo Step 1: Creating SQLite database...
if not exist "database\database.sqlite" (
    echo. > database\database.sqlite
    echo SQLite database created.
) else (
    echo SQLite database already exists.
)

echo.
echo Step 2: Installing Node.js dependencies...
npm install
if %errorlevel% neq 0 (
    echo Error installing Node.js dependencies
    pause
    exit /b 1
)
echo Node.js dependencies installed!

echo.
echo Step 3: Building frontend assets...
npm run build
if %errorlevel% neq 0 (
    echo Error building frontend assets
    pause
    exit /b 1
)
echo Frontend assets built!

echo.
echo ========================================
echo Setup completed!
echo ========================================
echo.
echo The application is ready to use with SQLite.
echo.
echo To start the application:
echo php artisan serve
echo.
echo Then visit: http://localhost:8000
echo.
echo Note: You'll need to run migrations manually:
echo php artisan migrate
echo php artisan db:seed
echo.
pause
