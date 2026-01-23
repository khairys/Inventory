<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

// Check user access to specific modules
class CheckModuleAccess
{
    // Handle incoming request and check module access
    public function handle(Request $request, Closure $next, $moduleId = null): Response
    {
        // Check if user is logged in
        if (!Session::has('user')) {
            return redirect()->route('login')->withErrors(['error' => 'Please login first.']);
        }

        // Allow access if no module ID specified
        if ($moduleId === null || $moduleId === '') {
            return $next($request);
        }

        $user = Session::get('user');
        $userId = $user['UserId'] ?? null;

        // Check if authentication is globally disabled
        $authEnabled = config('app.auth_enabled', true);
        if (!$authEnabled) {
            return $next($request);
        }

        // Allow superadmin bypass if enabled
        $superadminBypass = config('app.superadmin_bypass', false);
        if ($userId == 1 && $superadminBypass) {
            return $next($request);
        }

        // Check if user has access to module
        $userModules = Session::get('user_modules', []);
        
        if (empty($userModules)) {
            abort(403, 'You do not have permission to access this module.');
        }

        // Check if module exists in user's authorized modules
        if (isset($userModules[$moduleId])) {
            return $next($request);
        }

        // Access denied
        abort(403, 'You do not have permission to access this module.');
    }
}

