<?php
// Quick DB check for user login issue - Using Laravel DB
require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

try {
    echo "=== CHECKING DATABASE CONNECTION ===\n";
    DB::connection()->getPdo();
    echo "Database connected successfully!\n\n";
    
    echo "=== CHECKING USERS WITH 'intern' IN USERNAME ===\n\n";
    
    // Check all users with 'intern' in name
    $users = DB::select("SELECT UserLogon, UserPassCode, LinkToEmployee FROM ZOPR WHERE UserLogon LIKE '%intern%'");
    
    if (count($users) > 0) {
        foreach ($users as $user) {
            echo "UserLogon: {$user->UserLogon}\n";
            echo "UserPassCode: {$user->UserPassCode}\n";
            echo "LinkToEmployee: {$user->LinkToEmployee}\n";
            echo "---\n";
        }
    } else {
        echo "No users found with 'intern' in username\n";
    }
    
    echo "\n=== TESTING LOGIN WITH SP_ZLoginAuthUser ===\n\n";
    
    // Test login dengan Internship/123
    echo "1. Testing: Internship / 123\n";
    $result1 = DB::select("EXEC SP_ZLoginAuthUser ?, ?", ['Internship', '123']);
    
    if (count($result1) > 0) {
        $r = $result1[0];
        echo "   LogonStatus: {$r->LogonStatus}\n";
        echo "   PasswordStatus: {$r->PasswordStatus}\n";
        echo "   NamaUser: {$r->NamaUser}\n";
        echo "   Passwords (from DB): {$r->Passwords}\n";
    } else {
        echo "   No result returned\n";
    }
    
    echo "\n2. Testing: internship / 123\n";
    $result2 = DB::select("EXEC SP_ZLoginAuthUser ?, ?", ['internship', '123']);
    
    if (count($result2) > 0) {
        $r = $result2[0];
        echo "   LogonStatus: {$r->LogonStatus}\n";
        echo "   PasswordStatus: {$r->PasswordStatus}\n";
        echo "   NamaUser: {$r->NamaUser}\n";
        echo "   Passwords (from DB): {$r->Passwords}\n";
    } else {
        echo "   No result returned\n";
    }
    
    echo "\n3. Testing: internship / 357\n";
    $result3 = DB::select("EXEC SP_ZLoginAuthUser ?, ?", ['internship', '357']);
    
    if (count($result3) > 0) {
        $r = $result3[0];
        echo "   LogonStatus: {$r->LogonStatus}\n";
        echo "   PasswordStatus: {$r->PasswordStatus}\n";
        echo "   NamaUser: {$r->NamaUser}\n";
        echo "   Passwords (from DB): {$r->Passwords}\n";
    } else {
        echo "   No result returned\n";
    }
    
    echo "\n4. Testing: Internship / 357\n";
    $result4 = DB::select("EXEC SP_ZLoginAuthUser ?, ?", ['Internship', '357']);
    
    if (count($result4) > 0) {
        $r = $result4[0];
        echo "   LogonStatus: {$r->LogonStatus}\n";
        echo "   PasswordStatus: {$r->PasswordStatus}\n";
        echo "   NamaUser: {$r->NamaUser}\n";
        echo "   Passwords (from DB): {$r->Passwords}\n";
    } else {
        echo "   No result returned\n";
    }
    
    echo "\n=== CASE SENSITIVITY TEST ===\n";
    echo "SQL Server is case INSENSITIVE for WHERE clause by default\n";
    echo "So 'Internship' and 'internship' should return the same record\n";
    
} catch(\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo "Trace: " . $e->getTraceAsString();
}
