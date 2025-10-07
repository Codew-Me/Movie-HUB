@echo off
echo Setting up MovieHub Database...
echo.

echo Please make sure XAMPP is running and MySQL service is started.
echo.
pause

echo Creating database...
echo Attempting to create database using XAMPP MySQL...

REM Try XAMPP MySQL path first
if exist "C:\xampp\mysql\bin\mysql.exe" (
    "C:\xampp\mysql\bin\mysql.exe" -u root -e "CREATE DATABASE IF NOT EXISTS moviehub;"
    if %errorlevel% neq 0 (
        echo Error creating database with XAMPP MySQL.
        goto :manual_setup
    )
) else (
    echo XAMPP MySQL not found at default location.
    goto :manual_setup
)

echo Database 'moviehub' created successfully!
goto :update_env

:manual_setup
echo.
echo Please create the database manually:
echo 1. Go to http://localhost/phpmyadmin
echo 2. Click "New" in the left sidebar
echo 3. Enter database name: moviehub
echo 4. Click "Create"
echo.
pause

:update_env
echo Updating .env file for MySQL...
powershell -Command "(Get-Content .env) -replace 'DB_CONNECTION=sqlite', 'DB_CONNECTION=mysql' -replace '# DB_HOST=127.0.0.1', 'DB_HOST=127.0.0.1' -replace '# DB_PORT=3306', 'DB_PORT=3306' -replace '# DB_DATABASE=laravel', 'DB_DATABASE=moviehub' -replace '# DB_USERNAME=root', 'DB_USERNAME=root' -replace '# DB_PASSWORD=', 'DB_PASSWORD=' | Set-Content .env"

echo .env file updated for MySQL configuration.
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

echo.
echo ========================================
echo Database setup completed successfully!
echo ========================================
echo.
echo Database: moviehub
echo Host: localhost
echo Username: root
echo Password: (empty)
echo.
echo You can now run: php artisan serve
echo.
pause
