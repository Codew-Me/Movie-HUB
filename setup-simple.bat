@echo off
echo ========================================
echo MovieHub Simple Setup (No Laravel)
echo ========================================
echo.

echo This version works without Laravel framework
echo and uses simple PHP with SQLite database.
echo.

echo Step 1: Creating database directory...
if not exist "database" mkdir database

echo Step 2: Creating SQLite database...
if not exist "database\database.sqlite" (
    echo. > database\database.sqlite
    echo SQLite database created.
) else (
    echo SQLite database already exists.
)

echo.
echo Step 3: Installing Node.js dependencies...
npm install
if %errorlevel% neq 0 (
    echo Error installing Node.js dependencies
    pause
    exit /b 1
)
echo Node.js dependencies installed!

echo.
echo Step 4: Building frontend assets...
npm run build
if %errorlevel% neq 0 (
    echo Error building frontend assets
    pause
    exit /b 1
)
echo Frontend assets built!

echo.
echo ========================================
echo Setup completed successfully!
echo ========================================
echo.
echo To start the application:
echo 1. Make sure XAMPP Apache is running
echo 2. Visit: http://localhost/movie/simple-movie-app.php
echo.
echo Login Credentials:
echo Admin: admin@moviehub.com / 123
echo User: john@example.com / password
echo.
echo The application will automatically:
echo - Create the database tables
echo - Insert sample data
echo - Set up user accounts
echo.
pause
