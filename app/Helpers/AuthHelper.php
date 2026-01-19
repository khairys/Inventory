<?php

/**
 * Authorization Helpers
 * Menggunakan SP_ZUserAuth dan SP_ZOpenDocSeries
 */

if (!function_exists('can_access_module')) {
    /**
     * Check apakah user punya akses ke module
     */
    function can_access_module($moduleId)
    {
        if (!config('app.auth_enabled', true)) {
            return true;
        }

        $user = session('user');
        $userId = $user['UserId'] ?? null;

        if (!$userId) {
            return false;
        }

        $superadminBypass = config('app.superadmin_bypass', false);
        if ($userId == 1 && $superadminBypass) {
            return true;
        }

        $userModules = session('user_modules', []);
        
        if (empty($userModules)) {
            \Log::warning("can_access_module: user_modules empty for userId={$userId} - DENYING access");
            return false;
        }

        if (isset($userModules[$moduleId])) {
            return true;
        }

        \Log::info("can_access_module: Module {$moduleId} not in user_modules for userId={$userId} - DENYING access");
        return false;
    }
}

if (!function_exists('can_perform_action')) {
    /**
     * Check apakah user punya akses untuk melakukan action tertentu di module
     * 
     * SIMPLIFIED (Jan 19, 2026):
     * ==========================
     * MATCH DENGAN DESKTOP APP BEHAVIOR:
     * - SuperUser (UserId=1): FULL ACCESS to all modules & actions
     * - Regular User: Module access = ALL actions allowed
     * 
     * Tidak perlu check action-level di V_ZPRIV_MainActionUser.
     * Desktop app juga tidak check action-level, hanya module access.
     * 
     * Common actions: Open, Print, ADD, EDIT, DELETE, APPROVE, Cancel, Export, etc
     * 
     * Logic:
     * 1. IF UserId == 1 (SuperUser) → ALWAYS return true
     * 2. ELSE check module access → IF can_access_module() → return true
     * 3. ELSE → return false
     * 
     * @param int $moduleId
     * @param string $actionInitial (contoh: 'Open', 'ADD', 'EDIT', 'DELETE', 'Print')
     * @return bool
     */
    function can_perform_action($moduleId, $actionInitial)
    {
        // Check if auth is disabled
        if (!config('app.auth_enabled', true)) {
            return true;
        }

        $user = session('user');
        $userId = $user['UserId'] ?? null;

        if (!$userId) {
            return false;
        }

        if ($userId == 1) {
            \Log::info("can_perform_action: SuperUser (UserId=1) granted FULL ACCESS to moduleId={$moduleId}, action={$actionInitial}");
            return true;
        }

        $hasModuleAccess = can_access_module($moduleId);
        
        if ($hasModuleAccess) {
            \Log::info("can_perform_action: Module access granted → ALL ACTIONS allowed for userId={$userId}, moduleId={$moduleId}, action={$actionInitial}");
        } else {
            \Log::info("can_perform_action: Module access denied for userId={$userId}, moduleId={$moduleId}");
        }

        return $hasModuleAccess;
    }
}

if (!function_exists('can_use_document_series')) {
    /**
     * Check apakah user punya akses untuk document series
     */
    function can_use_document_series($moduleId, $docSeries)
    {
        if (!config('app.auth_enabled', true)) {
            return true;
        }

        $user = session('user');
        $userId = $user['UserId'] ?? null;

        // SuperAdmin bypass
        $superadminBypass = config('app.superadmin_bypass', false);
        if ($userId == 1 && $superadminBypass) {
            return true;
        }

        // ✅ SIMPLIFIED: If user can access module, can use any series
        // SP_ZOpenDocSeries will be called per-module when needed
        return can_access_module($moduleId);
    }
}

if (!function_exists('get_user_modules')) {
    /**
     * Get semua module yang boleh diakses user (untuk render sidebar)
     * 
     * MIGRASI (Jan 19, 2026):
     * ======================
     * Returns modules dari SP_ZUserAuth (loaded saat login)
     * 
     * Return format:
     * - Hierarchical: ParentId untuk build tree structure
     * - Sorted: ModSequence untuk ordering
     * - Complete metadata: Icon, Title, WebExecution, etc
     * 
     * @return array
     */
    function get_user_modules()
    {
        $userModules = session('user_modules', []);
        
        // Return as array (indexed by Id)
        return $userModules;
    }
}

if (!function_exists('get_user_document_series')) {
    /**
     * Get document series untuk module tertentu
     * 
     * FUTURE IMPLEMENTATION:
     * Will use SP_ZOpenDocSeries(@UserId, @ModuleId)
     * 
     * Saat ini: Return empty (akan di-implement per controller basis)
     * Controllers yang perlu doc series akan call SP_ZOpenDocSeries langsung
     * 
     * @param int $moduleId
     * @return array
     */
    function get_user_document_series($moduleId)
    {
        // ✅ Controllers will call SP_ZOpenDocSeries directly
        // Example: IssuedController::getDocumentSeries()
        return [];
    }
}

if (!function_exists('get_module_info')) {
    /**
     * Get informasi lengkap module dari session
     * 
     * @param int $moduleId
     * @return array|null
     */
    function get_module_info($moduleId)
    {
        $userModules = session('user_modules', []);
        return $userModules[$moduleId] ?? null;
    }
}

if (!function_exists('has_any_module_access')) {
    /**
     * Check apakah user punya akses ke minimal 1 module
     * 
     * @return bool
     */
    function has_any_module_access()
    {
        $userModules = session('user_modules', []);
        return !empty($userModules);
    }
}

