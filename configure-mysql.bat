@echo off
echo Configuring MovieHub for MySQL...
echo.

echo This script will update your .env file to use MySQL.
echo Make sure you have already created the 'moviehub' database in phpMyAdmin.
echo.

set /p confirm="Continue? (y/N): "
if /i not "%confirm%"=="y" (
    echo Operation cancelled.
    pause
    exit /b 0
)

echo.
echo Updating .env file for MySQL...
powershell -Command "(Get-Content .env) -replace 'DB_CONNECTION=sqlite', 'DB_CONNECTION=mysql' -replace '# DB_HOST=127.0.0.1', 'DB_HOST=127.0.0.1' -replace '# DB_PORT=3306', 'DB_PORT=3306' -replace '# DB_DATABASE=laravel', 'DB_DATABASE=moviehub' -replace '# DB_USERNAME=root', 'DB_USERNAME=root' -replace '# DB_PASSWORD=', 'DB_PASSWORD=' | Set-Content .env"

echo .env file updated successfully!
echo.

echo Testing database connection...
php artisan tinker --execute="try { DB::connection()->getPdo(); echo 'Database connection successful!'; } catch(Exception \$e) { echo 'Database connection failed: ' . \$e->getMessage(); echo 'Please make sure:'; echo '1. XAMPP MySQL service is running'; echo '2. Database moviehub exists in phpMyAdmin'; echo '3. MySQL credentials are correct'; }"
echo.

echo If the connection test passed, you can now run:
echo php artisan migrate
echo php artisan db:seed
echo.
pause
