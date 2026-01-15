<?php

if (!function_exists('can_access_module')) {
    /**
     * Check apakah user punya akses ke module tertentu
     * STRICT MODE: User harus punya explicit permission (Choice=1)
     * Seperti aplikasi desktop - icon berwarna = bisa akses, abu-abu = tidak bisa
     * 
     * @param int $moduleId
     * @return bool
     */
    function can_access_module($moduleId)
    {
        // Check if auth is disabled (for testing)
        if (!config('app.auth_enabled', false)) {
            return true; // Testing mode - allow all
        }

        $user = session('user');
        $userId = $user['UserId'] ?? null;

        // SuperAdmin selalu punya akses
        if ($userId == 1) {
            return true;
        }

        $userModules = session('user_modules', []);
        
        // STRICT: Check for explicit Choice=1 ONLY
        // No default allow - must have explicit permission
        foreach ($userModules as $module) {
            if ($module->Id == $moduleId && $module->Choice == 1) {
                return true;
            }
        }

        return false; // No permission = no access
    }
}

if (!function_exists('can_perform_action')) {
    /**
     * Check apakah user punya akses untuk melakukan action tertentu di module
     * STRICT MODE: User harus punya explicit permission
     * 
     * @param int $moduleId
     * @param string $actionInitial (contoh: 'ADD', 'EDIT', 'DELETE', 'EXPORT')
     * @return bool
     */
    function can_perform_action($moduleId, $actionInitial)
    {
        // Check if auth is disabled (for testing)
        if (!config('app.auth_enabled', false)) {
            return true; // Testing mode - allow all
        }

        $user = session('user');
        $userId = $user['UserId'] ?? null;

        // SuperAdmin selalu punya akses
        if ($userId == 1) {
            return true;
        }

        $userActions = session('user_actions', []);
        
        // STRICT: Check for explicit action permission ONLY
        // No default allow - must have explicit permission
        if (isset($userActions[$moduleId])) {
            foreach ($userActions[$moduleId] as $action) {
                if ($action['ActionInitial'] == $actionInitial && ($action['Choice'] ?? 1) == 1) {
                    return true;
                }
            }
        }

        return false; // No permission = no access
    }
}

if (!function_exists('can_use_document_series')) {
    /**
     * Check apakah user punya akses untuk menggunakan document series tertentu
     * STRICT MODE: User harus punya explicit permission
     * 
     * @param int $moduleId
     * @param string $docSeries
     * @return bool
     */
    function can_use_document_series($moduleId, $docSeries)
    {
        // Check if auth is disabled (for testing)
        if (!config('app.auth_enabled', false)) {
            return true; // Testing mode - allow all
        }

        $user = session('user');
        $userId = $user['UserId'] ?? null;

        // SuperAdmin selalu punya akses
        if ($userId == 1) {
            return true;
        }

        $userDocuments = session('user_documents', []);
        
        if (!isset($userDocuments[$moduleId])) {
            return false; // No permission = no access
        }

        foreach ($userDocuments[$moduleId] as $doc) {
            if ($doc['DocSeries'] == $docSeries) {
                // Check expiration
                $validUntil = strtotime($doc['ValidUntil']);
                $now = time();
                
                if ($validUntil >= $now) {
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
     * 
     * @return array
     */
    function get_user_modules()
    {
        $user = session('user');
        $userId = $user['UserId'] ?? null;

        // SuperAdmin: return semua module
        if ($userId == 1) {
            // Bisa query semua module dari DB atau return flag superadmin
            return session('user_modules', []);
        }

        $userModules = session('user_modules', []);
        $validModules = [];

        foreach ($userModules as $module) {
            if ($module->Choice == 1) {
                // Check expiration
                $activeUntil = strtotime($module->ActiveUntil);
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

        $validDocuments = [];
        foreach ($userDocuments[$moduleId] as $doc) {
            // Check expiration
            $validUntil = strtotime($doc['ValidUntil']);
            $now = time();
            
            if ($validUntil >= $now) {
                $validDocuments[] = $doc;
            }
        }

        return $validDocuments;
    }
}
