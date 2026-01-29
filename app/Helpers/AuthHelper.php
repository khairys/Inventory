<?php

// Helper untuk validasi akses dan otorisasi user

if (!function_exists('can_access_module')) {
    /** Cek akses ke module */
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
            return false;
        }

        return isset($userModules[$moduleId]);
    }
}

if (!function_exists('can_perform_action')) {
    /** Cek permission action di module */
    function can_perform_action($moduleId, $actionInitial)
    {
        if (!config('app.auth_enabled', true)) {
            return true;
        }

        $user = session('user');
        $userId = $user['UserId'] ?? null;

        if (!$userId) {
            return false;
        }

        if ($userId == 1) {
            return true;
        }

        return can_access_module($moduleId);
    }
}

if (!function_exists('can_use_document_series')) {
    /** Cek akses document series */
    function can_use_document_series($moduleId, $docSeries)
    {
        if (!config('app.auth_enabled', true)) {
            return true;
        }

        $user = session('user');
        $userId = $user['UserId'] ?? null;

        $superadminBypass = config('app.superadmin_bypass', false);
        if ($userId == 1 && $superadminBypass) {
            return true;
        }

        return can_access_module($moduleId);
    }
}

if (!function_exists('get_user_modules')) {
    /** Ambil daftar module user */
    function get_user_modules()
    {
        $userModules = session('user_modules', []);
        
        return $userModules;
    }
}

if (!function_exists('get_user_document_series')) {
    /** Ambil document series module */
    function get_user_document_series($moduleId)
    {
        return [];
    }
}

if (!function_exists('get_module_info')) {
    /** Ambil info module dari session */
    function get_module_info($moduleId)
    {
        $userModules = session('user_modules', []);
        return $userModules[$moduleId] ?? null;
    }
}

if (!function_exists('has_any_module_access')) {
    /** Cek apakah user memiliki akses minimal ke satu module */
    function has_any_module_access()
    {
        $userModules = session('user_modules', []);
        return !empty($userModules);
    }
}

