# Setup demo environment automation
# Edit the DB connection variables below to match your environment before running.
$mysqlExe = 'C:\\laragon\\bin\\mysql\\mysql-8.4.3-winx64\\bin\\mysql.exe'
$dbUser = 'root'
$dbPass = ''
$dbName = 'imwa'

Write-Host "Running migrations (will wipe database)."
php artisan migrate:fresh --force

Write-Host "Seeding base demo data (DemoSeeder + FullDummySeeder)."
php artisan db:seed --class=DatabaseSeeder

Write-Host "Importing stored procedures from scripts/demo_procedures.sql into $dbName"
& $mysqlExe -u $dbUser --password=$dbPass $dbName --execute="source ./scripts/demo_procedures.sql"

Write-Host "Done. Start server with: php artisan serve"
