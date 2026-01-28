<?php

namespace App\Traits;

/**
 * Trait HasPermissionCheck
 * Provides permission checking methods for controllers
 */
trait HasPermissionCheck
{
    /**
     * Check if user can perform action on module
     *
     * @param int $moduleId
     * @param string $action
     * @return bool
     */
    protected function checkPermission(int $moduleId, string $action): bool
    {
        return can_perform_action($moduleId, $action);
    }

    /**
     * Check if user can use document series
     *
     * @param int $moduleId
     * @param int $seriesNum
     * @return bool
     */
    protected function checkDocumentSeriesPermission(int $moduleId, int $seriesNum): bool
    {
        return can_use_document_series($moduleId, $seriesNum);
    }

    /**
     * Deny access with JSON response
     *
     * @param string $message
     * @param string $action
     * @return \Illuminate\Http\JsonResponse
     */
    protected function denyAccess(string $message, string $action = ''): \Illuminate\Http\JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => $message,
            'action' => $action,
            'code' => 'PERMISSION_DENIED'
        ], 403);
    }

    /**
     * Check permission and abort if denied
     *
     * @param int $moduleId
     * @param string $action
     * @param string|null $message
     * @return void
     */
    protected function authorizeAction(int $moduleId, string $action, ?string $message = null): void
    {
        if (!$this->checkPermission($moduleId, $action)) {
            $message = $message ?? "You do not have permission to perform this action: {$action}";
            abort(403, $message);
        }
    }
}
