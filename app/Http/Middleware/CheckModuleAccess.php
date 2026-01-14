<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware untuk check module access authorization
 * Menggunakan data dari SP_ZUserAuthGive yang sudah di-load saat login
 */
class CheckModuleAccess
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, $moduleId = null): Response
    {
        // Check jika user sudah login
        if (!Session::has('user')) {
            return redirect()->route('login')->withErrors(['error' => 'Silakan login terlebih dahulu.']);
        }

        $user = Session::get('user');
        $userId = $user['UserId'] ?? null;

        // SuperAdmin (UserId = 1) selalu punya akses penuh
        if ($userId == 1) {
            return $next($request);
        }

        // Check module access jika moduleId diberikan
        if ($moduleId !== null) {
            $userModules = Session::get('user_modules', []);
            
            // Check apakah user punya akses ke module ini
            $hasAccess = false;
            foreach ($userModules as $module) {
                if ($module->Id == $moduleId && $module->Choice == 1) {
                    // Check apakah akses masih valid (belum expired)
                    $activeUntil = strtotime($module->ActiveUntil);
                    $now = time();
                    
                    if ($activeUntil >= $now) {
                        $hasAccess = true;
                        break;
                    }
                }
            }

            if (!$hasAccess) {
                return redirect()->route('dashboard')
                    ->withErrors(['error' => 'Anda tidak memiliki akses ke halaman ini.']);
            }
        }

        return $next($request);
    }
}
