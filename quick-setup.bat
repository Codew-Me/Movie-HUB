@echo off
echo ========================================
echo MovieHub Quick Setup
echo ========================================
echo.

echo Step 1: Installing PHP dependencies...
composer install --no-interaction
if %errorlevel% neq 0 (
    echo Error installing PHP dependencies
    pause
    exit /b 1
)
echo PHP dependencies installed successfully!
echo.

echo Step 2: Installing Node.js dependencies...
npm install
if %errorlevel% neq 0 (
    echo Error installing Node.js dependencies
    pause
    exit /b 1
)
echo Node.js dependencies installed successfully!
echo.

echo Step 3: Generating application key...
php artisan key:generate
if %errorlevel% neq 0 (
    echo Error generating application key
    pause
    exit /b 1
)
echo Application key generated successfully!
echo.

echo Step 4: Database Setup
echo.
echo Choose your database:
echo 1. MySQL (XAMPP) - Recommended
echo 2. SQLite - Simpler
echo.
set /p db_choice="Enter your choice (1 or 2): "

if "%db_choice%"=="1" (
    echo.
    echo Setting up MySQL database...
    echo.
    echo IMPORTANT: Please make sure:
    echo 1. XAMPP is running
    echo 2. MySQL service is started in XAMPP Control Panel
    echo 3. Go to http://localhost/phpmyadmin
    echo 4. Create a new database named 'moviehub'
    echo.
    pause
    
    echo Updating .env file for MySQL...
    powershell -Command "(Get-Content .env) -replace 'DB_CONNECTION=sqlite', 'DB_CONNECTION=mysql' -replace '# DB_HOST=127.0.0.1', 'DB_HOST=127.0.0.1' -replace '# DB_PORT=3306', 'DB_PORT=3306' -replace '# DB_DATABASE=laravel', 'DB_DATABASE=moviehub' -replace '# DB_USERNAME=root', 'DB_USERNAME=root' -replace '# DB_PASSWORD=', 'DB_PASSWORD=' | Set-Content .env"
    echo .env file updated for MySQL.
) else (
    echo.
    echo Setting up SQLite database...
    if not exist "database\database.sqlite" (
        echo. > database\database.sqlite
    )
    echo SQLite database file created.
)

echo.
echo Step 5: Running database migrations...
php artisan migrate --force
if %errorlevel% neq 0 (
    echo Error running migrations. Please check your database setup.
    pause
    exit /b 1
)
echo Database migrations completed successfully!
echo.

echo Step 6: Seeding database with sample data...
php artisan db:seed --force
if %errorlevel% neq 0 (
    echo Error seeding database
    pause
    exit /b 1
)
echo Sample data added successfully!
echo.

echo Step 7: Building frontend assets...
npm run build
if %errorlevel% neq 0 (
    echo Error building frontend assets
    pause
    exit /b 1
)
echo Frontend assets built successfully!
echo.

echo ========================================
echo Setup completed successfully!
echo ========================================
echo.
echo Login Credentials:
echo Admin: admin@moviehub.com / 123
echo User: john@example.com / password
echo.
echo To start the application:
echo php artisan serve
echo.
echo Then visit: http://localhost:8000
echo.
pause
