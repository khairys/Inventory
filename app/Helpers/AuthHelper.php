<?php

if (!function_exists('can_access_module')) {
    /**
     * Check apakah user punya akses ke module tertentu
     * 
     * CRITICAL DISCOVERY (15 Jan 2026):
     * - Desktop app uses ZPRIV_MainActionUser (ACTION permissions) as gatekeeper!
     * - NOT ZPRIV_Main (module permissions)
     * - Access granted if user has ANY action with Choice=1 for that module
     * 
     * Desktop App Logic:
     * - Check: Does user have ANY action in ZPRIV_MainActionUser for this module?
     * - YES + Choice=1 + ActiveUntil valid → Can access
     * - NO or Choice=0 → Cannot access (grayed out/locked)
     * 
     * Evidence:
     * - internship & lesi: Have action permissions → CAN access Material
     * - jokky & ari: NO action permissions → CANNOT access Material
     * - We added module permissions (ZPRIV_Main) but they still can't access!
     * 
     * @param int $moduleId
     * @return bool
     */
    function can_access_module($moduleId)
    {
        // Check if auth is disabled (for testing)
        if (!config('app.auth_enabled', true)) {
            return true; // Testing mode - allow all
        }

        $user = session('user');
        $userId = $user['UserId'] ?? null;

        // If no user in session, deny (not logged in)
        if (!$userId) {
            return false;
        }

        // SuperAdmin bypass (configurable)
        $superadminBypass = config('app.superadmin_bypass', false);
        if ($userId == 1 && $superadminBypass) {
            return true; // Bypass enabled
        }

        // ✅ STRICT MODE: DENY by default
        $userActions = session('user_actions', []);
        
        // If session not loaded, DENY
        if (empty($userActions)) {
            \Log::warning("can_access_module: user_actions empty for userId={$userId}, module={$moduleId} - DENYING access");
            return false;
        }

        // If module not in actions, DENY
        if (!isset($userActions[$moduleId])) {
            \Log::info("can_access_module: Module {$moduleId} not in user_actions for userId={$userId} - DENYING access");
            return false;
        }

        // Module exists - check for valid actions
        foreach ($userActions[$moduleId] as $action) {
            if (isset($action['Choice']) && $action['Choice'] == 1) {
                // Verify ActiveUntil
                $activeUntil = strtotime($action['ActiveUntil'] ?? '2999-12-31');
                if ($activeUntil >= time()) {
                    return true; // Has valid action
                }
            }
        }

        // All actions have Choice=0 - explicitly denied
        \Log::info("can_access_module: Access denied for userId={$userId}, module={$moduleId} - all actions Choice=0");
        return false;
    }
}

if (!function_exists('can_perform_action')) {
    /**
     * Check apakah user punya akses untuk melakukan action tertentu di module
     * 
     * Desktop App Logic:
     * - Check specific action from ZPRIV_MainActionUser
     * - Choice=1 + ActiveUntil valid → Can perform
     * 
     * @param int $moduleId
     * @param string $actionInitial (contoh: 'Open', 'Print', 'AppDept', 'Cancel')
     * @return bool
     */
    function can_perform_action($moduleId, $actionInitial)
    {
        // Check if auth is disabled (for testing)
        if (!config('app.auth_enabled', true)) {
            return true; // Testing mode - allow all
        }

        $user = session('user');
        $userId = $user['UserId'] ?? null;

        // If no user, deny
        if (!$userId) {
            return false;
        }

        // SuperAdmin bypass (consistent with can_access_module)
        $superadminBypass = config('app.superadmin_bypass', false);
        
        if ($userId == 1 && $superadminBypass) {
            return true; // Bypass enabled
        }

        $userActions = session('user_actions', []);
        
        // ✅ STRICT MODE: DENY by default
        if (empty($userActions)) {
            \Log::warning("can_perform_action: user_actions empty for userId={$userId}, module={$moduleId}, action={$actionInitial} - DENYING access");
            return false;
        }

        // If module not found, DENY
        if (!isset($userActions[$moduleId])) {
            \Log::info("can_perform_action: Module {$moduleId} not in user_actions for userId={$userId}, action={$actionInitial} - DENYING access");
            return false;
        }
        
        // Module exists - check for specific action
        foreach ($userActions[$moduleId] as $action) {
            if (isset($action['ActionInitial']) && 
                $action['ActionInitial'] == $actionInitial && 
                isset($action['Choice']) && 
                $action['Choice'] == 1) {
                
                // Check ActiveUntil
                if (isset($action['ActiveUntil'])) {
                    $activeUntil = strtotime($action['ActiveUntil']);
                    $now = time();
                    if ($activeUntil >= $now) {
                        return true;
                    }
                } else {
                    return true; // No expiry date
                }
            }
        }

        // No matching action found - DENY (user has module but not this specific action)
        \Log::info("can_perform_action: Access denied for userId={$userId}, module={$moduleId}, action={$actionInitial} - no matching action with Choice=1");
        return false;
    }
}

if (!function_exists('can_use_document_series')) {
    /**
     * Check apakah user punya akses untuk menggunakan document series tertentu
     * TRIPLE VALIDATION: Recorded=1 AND Active=1 AND ValidUntil >= TODAY
     * 
     * @param int $moduleId
     * @param string $docSeries
     * @return bool
     */
    function can_use_document_series($moduleId, $docSeries)
    {
        // Check if auth is disabled (for testing)
        if (!config('app.auth_enabled', true)) {
            return true; // Testing mode - allow all
        }

        $user = session('user');
        $userId = $user['UserId'] ?? null;

        // ✅ CRITICAL FIX: Consistent bypass logic
        $superadminBypass = config('app.superadmin_bypass', false);
        
        if ($userId == 1 && $superadminBypass) {
            return true; // Bypass enabled
        }

        $userDocuments = session('user_documents', []);
        
        if (!isset($userDocuments[$moduleId])) {
            return false; // No permission = no access
        }

        foreach ($userDocuments[$moduleId] as $doc) {
            if ($doc['DocSeries'] == $docSeries) {
                // ✅ CRITICAL: Triple validation
                // 1. Recorded = 1 (user ada di ZPRIV_DocSetting)
                // 2. Active = 1 (series aktif untuk user)
                // 3. ValidUntil >= TODAY (belum expired)
                $validUntil = strtotime($doc['ValidUntil']);
                $now = time();
                
                if (isset($doc['Recorded']) && $doc['Recorded'] == 1 &&
                    isset($doc['Active']) && $doc['Active'] == 1 &&
                    $validUntil >= $now) {
                    return true;
                }
            }
        }

        return false;
    }
}

if (!function_exists('get_user_modules')) {
    /**
     * Get semua module yang boleh diakses user (untuk render sidebar)
     * Returns modules dengan Choice=1 dan belum expired
     * 
     * @return array
     */
    function get_user_modules()
    {
        $user = session('user');
        $userId = $user['UserId'] ?? null;

        $userModules = session('user_modules', []);

        // ✅ CRITICAL FIX: SuperAdmin with bypass returns ALL active modules
        // Without bypass: SuperAdmin must also have Choice=1
        $superadminBypass = config('app.superadmin_bypass', false);
        
        if ($userId == 1 && $superadminBypass) {
            // Bypass enabled: return ALL modules (ignore Choice)
            return array_filter($userModules, function($m) {
                $activeUntil = strtotime($m['ActiveUntil'] ?? '1900-01-01');
                return $activeUntil >= time();
            });
        }

        // ✅ FIX: Filter by Choice=1 AND ActiveUntil
        $validModules = [];
        foreach ($userModules as $module) {
            if (isset($module['Choice']) && $module['Choice'] == 1) {
                // Check expiration
                $activeUntil = strtotime($module['ActiveUntil'] ?? '1900-01-01');
                $now = time();
                
                if ($activeUntil >= $now) {
                    $validModules[] = $module;
                }
            }
        }

        return $validModules;
    }
}

if (!function_exists('get_user_document_series')) {
    /**
     * Get semua document series yang boleh diakses user di module tertentu
     * Filter by: Recorded=1, Active=1, ValidUntil >= TODAY
     * 
     * @param int $moduleId
     * @return array
     */
    function get_user_document_series($moduleId)
    {
        $user = session('user');
        $userId = $user['UserId'] ?? null;

        $userDocuments = session('user_documents', []);
        
        if (!isset($userDocuments[$moduleId])) {
            return [];
        }

        // ✅ FIX: Filter dengan triple validation
        $validDocuments = [];
        foreach ($userDocuments[$moduleId] as $doc) {
            // Check: Recorded=1, Active=1, ValidUntil
            $validUntil = strtotime($doc['ValidUntil']);
            $now = time();
            
            if (isset($doc['Recorded']) && $doc['Recorded'] == 1 &&
                isset($doc['Active']) && $doc['Active'] == 1 &&
                $validUntil >= $now) {
                $validDocuments[] = $doc;
            }
        }

        return $validDocuments;
    }
}
