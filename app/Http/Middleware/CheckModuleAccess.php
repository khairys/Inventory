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
            
            // Check apakah user punya akses ke module ini dengan Choice=1
            $hasAccess = false;
            foreach ($userModules as $module) {
                if ($module->Id == $moduleId && $module->Choice == 1) {
                    // Module found with permission granted
                    $hasAccess = true;
                    break;
                }
            }
            
            // IMPORTANT: Default behavior for backward compatibility
            // If user has NO permissions set at all (all Choice=0),
            // allow access to Material modules (6, 7, 8)
            // This matches original application behavior where database permissions
            // are not strictly enforced
            if (!$hasAccess) {
                $totalChoiceOne = 0;
                foreach ($userModules as $module) {
                    if ($module->Choice == 1) {
                        $totalChoiceOne++;
                    }
                }
                
                // If NO modules have Choice=1, allow Material module access
                if ($totalChoiceOne == 0 && in_array($moduleId, [6, 7, 8])) {
                    $hasAccess = true;
                }
            }

            // Block access if user doesn't have permission
            if (!$hasAccess) {
                return redirect()->route('dashboard');
            }
        }

        return $next($request);
    }
}
