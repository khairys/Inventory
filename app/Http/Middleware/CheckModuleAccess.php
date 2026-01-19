<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware untuk check module access authorization
 * 
 * MIGRASI KE DB STORED PROCEDURES (Jan 19, 2026):
 * ===============================================
 * Menggunakan data dari SP_ZUserAuth yang loaded saat login
 * 
 * Logic:
 * - Check if module exists in user_modules session
 * - SP_ZUserAuth already filtered authorized modules
 * - Module exists = Access granted
 */
class CheckModuleAccess
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string|null  $moduleId  Module ID yang required untuk akses route ini
     */
    public function handle(Request $request, Closure $next, $moduleId = null): Response
    {
        // Check jika user sudah login
        if (!Session::has('user')) {
            return redirect()->route('login')->withErrors(['error' => 'Silakan login terlebih dahulu.']);
        }

        // Jika tidak ada moduleId di-specify, allow access (route tidak butuh permission)
        if ($moduleId === null || $moduleId === '') {
            return $next($request);
        }

        $user = Session::get('user');
        $userId = $user['UserId'] ?? null;

        // ✅ CRITICAL FIX: AUTH_ENABLED check FIRST (for global testing)
        $authEnabled = config('app.auth_enabled', true);
        if (!$authEnabled) {
            return $next($request);
        }

        // ✅ SuperAdmin bypass
        $superadminBypass = config('app.superadmin_bypass', false);
        if ($userId == 1 && $superadminBypass) {
            return $next($request);
        }

        // ✅ SIMPLIFIED: Check if module exists in user_modules
        // SP_ZUserAuth already filtered authorized modules
        $userModules = Session::get('user_modules', []);
        
        if (empty($userModules)) {
            \Log::warning("CheckModuleAccess: user_modules empty for userId={$userId} - DENYING access to module {$moduleId}");
            return redirect()->route('dashboard')
                ->withErrors(['error' => 'Anda tidak memiliki akses ke modul ini.']);
        }

        // Check if module exists (SP_ZUserAuth already filtered)
        if (isset($userModules[$moduleId])) {
            \Log::info("CheckModuleAccess: Access GRANTED for userId={$userId} to module {$moduleId}");
            return $next($request);
        }

        // Module not found - DENY
        \Log::info("CheckModuleAccess: Module {$moduleId} not found for userId={$userId} - DENYING access");
        return redirect()->route('dashboard')
            ->withErrors(['error' => 'Anda tidak memiliki akses ke modul ini.']);
    }
}

