@echo off
echo Resetting MovieHub Database...
echo.
echo WARNING: This will delete all data in your database!
echo.
set /p confirm="Are you sure you want to continue? (y/N): "

if /i not "%confirm%"=="y" (
    echo Operation cancelled.
    pause
    exit /b 0
)

echo.
echo Dropping all tables and recreating...
php artisan migrate:fresh --force
if %errorlevel% neq 0 (
    echo Error resetting database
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
echo Database reset completed successfully!
echo ========================================
echo.
echo Default login credentials:
echo Admin: admin@moviehub.com / 123
echo User: john@example.com / password
echo.
pause
