<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware untuk check module access authorization
 * BLOCK PAGE ACCESS seperti aplikasi desktop - icon berwarna/tidak berwarna
 * Menggunakan data dari SP_ZUserAuthGive yang sudah di-load saat login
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
            // Testing mode - ALLOW ALL access
            return $next($request);
        }

        // ✅ SuperAdmin bypass
        $superadminBypass = config('app.superadmin_bypass', false);
        if ($userId == 1 && $superadminBypass) {
            return $next($request); // SuperAdmin bypass enabled
        }

        // ✅ STRICT MODE: DENY by default, only allow with explicit permissions
        $userActions = Session::get('user_actions', []);
        
        // If session empty, DENY
        if (empty($userActions)) {
            \Log::warning("CheckModuleAccess: user_actions empty for userId={$userId}, DENYING access to module {$moduleId}");
            return redirect()->route('dashboard')
                ->withErrors(['error' => 'Anda tidak memiliki akses ke modul ini.']);
        }

        // If module not found, DENY
        if (!isset($userActions[$moduleId])) {
            \Log::info("CheckModuleAccess: Module {$moduleId} not found for userId={$userId}, DENYING access");
            return redirect()->route('dashboard')
                ->withErrors(['error' => 'Anda tidak memiliki akses ke modul ini.']);
        }

        // Module exists in actions - check if ANY action has Choice=1
        $hasValidAction = false;
        foreach ($userActions[$moduleId] as $action) {
            if (isset($action['Choice']) && $action['Choice'] == 1) {
                // Check ActiveUntil
                $activeUntil = strtotime($action['ActiveUntil'] ?? '2999-12-31');
                if ($activeUntil >= time()) {
                    $hasValidAction = true;
                    break;
                }
            }
        }

        if (!$hasValidAction) {
            // ALL actions have Choice=0 - user explicitly DENIED
            \Log::info("CheckModuleAccess: Access DENIED for userId={$userId} to module {$moduleId} - all actions Choice=0");
            return redirect()->route('dashboard')
                ->withErrors(['error' => 'Anda tidak memiliki akses ke modul ini.']);
        }

        // User has valid action permissions - ALLOW
        \Log::info("CheckModuleAccess: Access GRANTED for userId={$userId} to module {$moduleId}");
        return $next($request);
    }
}

