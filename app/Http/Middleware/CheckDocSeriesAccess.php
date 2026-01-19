<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

/**
 * Middleware: Check Document Series Access
 * 
 * Validates apakah user punya akses ke document series tertentu
 * Triple validation: Recorded=1, Active=1, ValidUntil >= TODAY
 * 
 * Usage di routes:
 * Route::post('/issued/generate-docno', [IssuedController::class, 'generateDocNo'])
 *     ->middleware('checkDocSeries:8'); // 8 = Module ID
 */
class CheckDocSeriesAccess
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @param  int  $moduleId
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next, int $moduleId)
    {
        // Get document series from request (bisa dari berbagai field)
        $docSeries = $request->input('doc_series') 
                  ?? $request->input('series') 
                  ?? $request->input('docSeries');

        if (!$docSeries) {
            // Jika tidak ada series di request, skip validation (mungkin GET request)
            return $next($request);
        }

        // Check if user authenticated
        $user = session('user');
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized - Please login',
                'code' => 'UNAUTHORIZED'
            ], 401);
        }

        $userId = $user['UserId'] ?? null;

        // SuperAdmin bypass
        if ($userId == 1) {
            return $next($request);
        }

        // Validate document series access
        if (!can_use_document_series($moduleId, $docSeries)) {
            Log::warning('Document series access denied', [
                'userId' => $userId,
                'moduleId' => $moduleId,
                'docSeries' => $docSeries,
                'ip' => $request->ip(),
                'url' => $request->fullUrl()
            ]);

            return response()->json([
                'success' => false,
                'message' => "You do not have permission to use document series {$docSeries}. Please contact administrator to grant access.",
                'code' => 'DOC_SERIES_ACCESS_DENIED',
                'details' => [
                    'moduleId' => $moduleId,
                    'docSeries' => $docSeries
                ]
            ], 403);
        }

        // Access granted
        return $next($request);
    }
}
