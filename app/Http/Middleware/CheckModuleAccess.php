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
        if ($moduleId === null) {
            return $next($request);
        }

        $user = Session::get('user');
        $userId = $user['UserId'] ?? null;

        // SuperAdmin (UserId=1) always has access to all modules
        if ($userId == 1) {
            return $next($request);
        }

        // Check AUTH_ENABLED config
        $authEnabled = config('app.auth_enabled', false);
        if (!$authEnabled) {
            // Testing mode - allow all access
            return $next($request);
        }

        // Get user's module permissions from session
        $userModules = Session::get('user_modules', []);

        // Check if user has access to this module (Choice=1)
        $hasAccess = false;
        foreach ($userModules as $module) {
            if ($module->Id == $moduleId && $module->Choice == 1) {
                $hasAccess = true;
                break;
            }
        }

        if (!$hasAccess) {
            // User does NOT have access - BLOCK entirely like desktop app (grayed out icon)
            return redirect()->route('dashboard')
                ->withErrors(['error' => 'Anda tidak memiliki akses ke modul ini. Silakan hubungi administrator untuk mendapatkan izin akses.']);
        }

        // User has access - allow
        return $next($request);
    }
}

