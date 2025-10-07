@echo off
echo Checking MovieHub Database Configuration...
echo.

echo Current database configuration:
findstr "DB_" .env
echo.

echo Testing database connection...
php artisan tinker --execute="try { DB::connection()->getPdo(); echo 'Database connection successful!'; } catch(Exception \$e) { echo 'Database connection failed: ' . \$e->getMessage(); }"
echo.

echo Checking if tables exist...
php artisan tinker --execute="try { \$tables = DB::select('SHOW TABLES'); echo 'Tables found: ' . count(\$tables); foreach(\$tables as \$table) { echo ' - ' . array_values((array)\$table)[0]; } } catch(Exception \$e) { echo 'Error checking tables: ' . \$e->getMessage(); }"
echo.

echo Checking sample data...
php artisan tinker --execute="try { \$users = App\Models\User::count(); \$movies = App\Models\Movie::count(); \$shows = App\Models\Show::count(); echo 'Users: ' . \$users . ', Movies: ' . \$movies . ', Shows: ' . \$shows; } catch(Exception \$e) { echo 'Error checking data: ' . \$e->getMessage(); }"
echo.

pause
