<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class AnalyzeUserPermissions extends Command
{
    protected $signature = 'auth:analyze {userId}';
    protected $description = 'Analyze user permissions by UserId (skip login test)';

    public function handle()
    {
        $userId = $this->argument('userId');
        
        $this->info("━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━");
        $this->info("🔍 PERMISSION ANALYSIS FOR USERID: {$userId}");
        $this->info("━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━");
        $this->newLine();

        try {
            // 1. Check Module Permissions via SP
            $this->info("📝 STEP 1: Module Permissions (SP_ZUserAuthGive)");
            $this->line("─────────────────────────────────────────────────────");
            
            // Get modules (type 1) and actions (type 2)
            $modules = DB::select("CALL SP_ZUserAuthGive(?, ?, ?)", [$userId, 1, 'debug']);
            $actions = DB::select("CALL SP_ZUserAuthGive(?, ?, ?)", [$userId, 2, 'debug']);
            
            if (empty($modules)) {
                $this->error("❌ NO MODULE PERMISSIONS FOUND via SP_ZUserAuthGive");
                $this->warn("This user cannot access ANY modules.");
                $this->newLine();
                $byModule = [];
            } else {
                $this->info("✅ Found " . count($modules) . " modules and " . count($actions) . " actions from SP");
                
                // Build module structure
                $byModule = [];
                foreach ($modules as $module) {
                    $modId = $module->Id;
                    $byModule[$modId] = [
                        'Id' => $modId,
                        'Name' => $module->ModTitle ?? $module->Nama ?? 'Unknown',
                        'ParentId' => $module->ParentId ?? 0,
                        'Choice' => $module->Choice ?? 0,
                        'ActiveUntil' => $module->ActiveUntil ?? 'N/A',
                        'Actions' => []
                    ];
                }
                
                // Add actions to modules
                foreach ($actions as $action) {
                    $modId = $action->ModuleId ?? 0;
                    if (isset($byModule[$modId])) {
                        $byModule[$modId]['Actions'][] = [
                            'Action' => $action->ActionInitial ?? 'Unknown',
                            'Choice' => $action->Choice ?? 0,
                            'ActiveUntil' => $action->ActiveUntil ?? 'N/A'
                        ];
                    }
                }
                
                // Display modules with focus on Material modules (6, 7, 8)
                $this->newLine();
                $materialModules = [6, 7, 8];
                $hasAnyMaterialAccess = false;
                
                foreach ($byModule as $module) {
                    $isMaterial = in_array($module['Id'], $materialModules);
                    if ($isMaterial) {
                        $status = $module['Choice'] == 1 ? '✅ ALLOWED' : '❌ BLOCKED (Choice=0)';
                        $this->line("  Module {$module['Id']}: {$module['Name']} - {$status}");
                        $this->line("    ParentId: {$module['ParentId']}, ActiveUntil: {$module['ActiveUntil']}");
                        
                        if ($module['Choice'] == 1) {
                            $hasAnyMaterialAccess = true;
                            
                            if (!empty($module['Actions'])) {
                                $this->line("    Actions:");
                                $enabledActions = 0;
                                foreach ($module['Actions'] as $action) {
                                    $actStatus = $action['Choice'] == 1 ? '✅' : '❌';
                                    if ($action['Choice'] == 1) {
                                        $enabledActions++;
                                    }
                                    $this->line("      {$actStatus} {$action['Action']} (ActiveUntil: {$action['ActiveUntil']})");
                                }
                                
                                if ($enabledActions == 0) {
                                    $this->error("      ⚠️  WARNING: Module enabled but NO actions have Choice=1!");
                                }
                            } else {
                                $this->error("    ⚠️  WARNING: Module enabled but NO actions defined!");
                            }
                        }
                        $this->newLine();
                    }
                }
                
                if (!$hasAnyMaterialAccess) {
                    $this->error("❌ CRITICAL: User has NO ACCESS to Material modules (6, 7, 8)");
                    $this->warn("This is why user gets redirected to dashboard!");
                }
            }

            // 2. Check Document Series
            $this->info("📝 STEP 2: Document Series Permissions (SP_ZUserAuthDOC)");
            $this->line("─────────────────────────────────────────────────────");
            
            // SP_ZUserAuthDOC requires @UserId, @nTypeGrid (2), @UserName
            $docPerms = DB::select("CALL SP_ZUserAuthDOC(?, ?, ?)", [$userId, 2, 'debug']);
            
            if (empty($docPerms)) {
                $this->error("❌ NO DOCUMENT SERIES PERMISSIONS");
            } else {
                $this->info("✅ Found " . count($docPerms) . " document series");
                $this->newLine();
                
                $validDocs = 0;
                foreach ($docPerms as $doc) {
                    if ($doc->ModuleId == 7 || $doc->ModuleId == 8) {
                        $recorded = $doc->Recorded == 1 ? '✅' : '❌';
                        $active = $doc->Active == 1 ? '✅' : '❌';
                        $validUntil = strtotime($doc->ValidUntil) >= time() ? '✅' : '❌ EXPIRED';
                        
                        $isValid = ($doc->Recorded == 1 && $doc->Active == 1 && strtotime($doc->ValidUntil) >= time());
                        if ($isValid) {
                            $validDocs++;
                        }
                        
                        $status = $isValid ? '✅ VALID' : '❌ INVALID';
                        
                        $this->line("  Module {$doc->ModuleId}, Series {$doc->DocSeries}: {$status}");
                        $this->line("    Recorded: {$recorded}, Active: {$active}, ValidUntil: {$doc->ValidUntil} {$validUntil}");
                    }
                }
                
                if ($validDocs == 0) {
                    $this->error("  ⚠️  WARNING: No VALID document series for modules 7 & 8!");
                }
            }
            $this->newLine();

            // 3. Direct DB Check
            $this->info("📝 STEP 3: Raw Database Check");
            $this->line("─────────────────────────────────────────────────────");
            
            // ZPRIV_Main - Module access
            $mainPriv = DB::select("SELECT * FROM ZPRIV_Main WHERE UserId = ? AND ModuleId IN (6, 7, 8)", [$userId]);
            $this->line("ZPRIV_Main (Material modules only):");
            if (empty($mainPriv)) {
                $this->error("  ❌ NO RECORDS - User has no module access configured!");
            } else {
                foreach ($mainPriv as $rec) {
                    $status = $rec->Choice == 1 ? '✅ Enabled' : '❌ Disabled';
                    $this->line("    Module {$rec->ModuleId}: Choice={$rec->Choice} {$status}, ActiveUntil={$rec->ActiveUntil}");
                }
            }
            $this->newLine();
            
            // ZPRIV_MainActionUser - Action permissions
            $actionPriv = DB::select("SELECT mau.*, ma.ActionInitial FROM ZPRIV_MainActionUser mau 
                JOIN ZPRIV_MainAction ma ON mau.ActionId = ma.ActionId 
                WHERE mau.UserId = ? AND mau.ModuleId IN (6, 7, 8) AND mau.Choice = 1", [$userId]);
            $this->line("ZPRIV_MainActionUser (Enabled actions for Material modules):");
            if (empty($actionPriv)) {
                $this->error("  ❌ NO ENABLED ACTIONS - User cannot perform any operations!");
            } else {
                $byMod = [];
                foreach ($actionPriv as $rec) {
                    if (!isset($byMod[$rec->ModuleId])) {
                        $byMod[$rec->ModuleId] = [];
                    }
                    $byMod[$rec->ModuleId][] = $rec->ActionInitial;
                }
                foreach ($byMod as $modId => $actions) {
                    $this->info("    Module {$modId}: " . implode(', ', $actions));
                }
            }
            $this->newLine();

            // 4. THE ROOT CAUSE DIAGNOSIS
            $this->info("📝 STEP 4: ROOT CAUSE DIAGNOSIS");
            $this->line("─────────────────────────────────────────────────────");
            
            $problems = [];
            $solutions = [];
            
            // Check if user has module access
            if (empty($mainPriv)) {
                $problems[] = "User has NO module access in ZPRIV_Main";
                $solutions[] = "INSERT INTO ZPRIV_Main (UserId, ModuleId, Choice, ActiveUntil) VALUES ({$userId}, 6/7/8, 1, '2030-12-31')";
            } else {
                // Check if any module has Choice=1
                $hasEnabledModule = false;
                foreach ($mainPriv as $rec) {
                    if ($rec->Choice == 1) {
                        $hasEnabledModule = true;
                        break;
                    }
                }
                
                if (!$hasEnabledModule) {
                    $problems[] = "Modules exist but ALL have Choice=0 (disabled)";
                    $solutions[] = "UPDATE ZPRIV_Main SET Choice=1 WHERE UserId={$userId} AND ModuleId IN (6,7,8)";
                }
            }
            
            // Check if user has actions
            if (empty($actionPriv)) {
                $problems[] = "User has NO action permissions in ZPRIV_MainActionUser";
                $solutions[] = "INSERT action permissions (VIEW, ADD, EDIT, DELETE, etc.)";
            }
            
            if (!empty($problems)) {
                $this->error("❌ PROBLEMS FOUND:");
                foreach ($problems as $i => $prob) {
                    $this->line("  " . ($i + 1) . ". " . $prob);
                }
                $this->newLine();
                
                $this->warn("💡 SOLUTIONS:");
                foreach ($solutions as $i => $sol) {
                    $this->line("  " . ($i + 1) . ". " . $sol);
                }
                $this->newLine();
                
                $this->line("🔧 AUTOMATIC FIX SQL:");
                $this->line("─────────────────────────────────────────────────────");
                $this->displayFixSQL($userId);
            } else {
                $this->info("✅ No obvious database issues found.");
                $this->warn("User might be redirected due to middleware blocking access.");
                $this->line("Check CheckModuleAccess middleware is using array syntax correctly.");
            }

            return 0;

        } catch (\Exception $e) {
            $this->error("❌ ERROR: " . $e->getMessage());
            return 1;
        }
    }

    private function displayFixSQL($userId)
    {
        $this->newLine();
        $this->line("-- ============================================");
        $this->line("-- AUTO-FIX SQL FOR USERID: {$userId}");
        $this->line("-- Run this in SQL Server Management Studio");
        $this->line("-- ============================================");
        $this->newLine();
        
        $this->line("-- 1. Grant Module Access to Material modules");
        $this->line("DELETE FROM ZPRIV_Main WHERE UserId = {$userId} AND ModuleId IN (6, 7, 8);");
        $this->line("INSERT INTO ZPRIV_Main (UserId, ModuleId, Choice, ActiveUntil) VALUES");
        $this->line("  ({$userId}, 6, 1, '2030-12-31'), -- Material Stock");
        $this->line("  ({$userId}, 7, 1, '2030-12-31'), -- Material Received");
        $this->line("  ({$userId}, 8, 1, '2030-12-31'); -- Material Issued");
        $this->newLine();
        
        $this->line("-- 2. Grant ALL Action Permissions");
        $this->line("DELETE FROM ZPRIV_MainActionUser WHERE UserId = {$userId} AND ModuleId IN (6, 7, 8);");
        $this->line("INSERT INTO ZPRIV_MainActionUser (UserId, ModuleId, ActionId, Choice, ActiveUntil)");
        $this->line("SELECT {$userId}, ModuleId, ActionId, 1, '2030-12-31'");
        $this->line("FROM ZPRIV_MainAction");
        $this->line("WHERE ModuleId IN (6, 7, 8);");
        $this->newLine();
        
        $this->line("-- 3. Grant Document Series Access");
        $this->line("DELETE FROM ZPRIV_DocSetting WHERE UserId = {$userId} AND ModuleId IN (7, 8);");
        $this->line("INSERT INTO ZPRIV_DocSetting (UserId, ModuleId, DocSeries, Recorded, Active, ValidUntil) VALUES");
        $this->line("  ({$userId}, 8, 235, 1, 1, '2030-12-31'), -- Material Issued");
        $this->line("  ({$userId}, 7, 274, 1, 1, '2030-12-31'); -- Material Received");
        $this->newLine();
        
        $this->warn("⚠️  IMPORTANT: After running this SQL, user MUST RE-LOGIN!");
        $this->newLine();
    }
}
