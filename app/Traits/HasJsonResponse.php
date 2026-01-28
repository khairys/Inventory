<?php

namespace App\Traits;

use Illuminate\Support\Facades\Log;

/**
 * Trait HasJsonResponse
 * Provides standardized JSON response methods
 */
trait HasJsonResponse
{
    /**
     * Success response
     *
     * @param mixed $data
     * @param string $message
     * @param int $statusCode
     * @return \Illuminate\Http\JsonResponse
     */
    protected function successResponse($data = null, string $message = 'Success', int $statusCode = 200): \Illuminate\Http\JsonResponse
    {
        $response = [
            'success' => true,
            'message' => $message
        ];
        
        if ($data !== null) {
            $response['data'] = $data;
        }
        
        return response()->json($response, $statusCode);
    }

    /**
     * Error response
     *
     * @param string $message
     * @param int $statusCode
     * @param string|null $code
     * @param array|null $errors
     * @return \Illuminate\Http\JsonResponse
     */
    protected function errorResponse(string $message, int $statusCode = 500, ?string $code = null, ?array $errors = null): \Illuminate\Http\JsonResponse
    {
        $response = [
            'success' => false,
            'message' => $message
        ];
        
        if ($code) {
            $response['code'] = $code;
        }
        
        if ($errors) {
            $response['errors'] = $errors;
        }
        
        return response()->json($response, $statusCode);
    }

    /**
     * Not found response
     *
     * @param string $message
     * @return \Illuminate\Http\JsonResponse
     */
    protected function notFoundResponse(string $message = 'Resource not found'): \Illuminate\Http\JsonResponse
    {
        return $this->errorResponse($message, 404, 'NOT_FOUND');
    }

    /**
     * Unauthorized response
     *
     * @param string $message
     * @return \Illuminate\Http\JsonResponse
     */
    protected function unauthorizedResponse(string $message = 'User not authenticated'): \Illuminate\Http\JsonResponse
    {
        return $this->errorResponse($message, 401, 'UNAUTHORIZED');
    }

    /**
     * Forbidden response
     *
     * @param string $message
     * @param string $action
     * @return \Illuminate\Http\JsonResponse
     */
    protected function forbiddenResponse(string $message, string $action = ''): \Illuminate\Http\JsonResponse
    {
        $response = [
            'success' => false,
            'message' => $message,
            'code' => 'PERMISSION_DENIED'
        ];
        
        if ($action) {
            $response['action'] = $action;
        }
        
        return response()->json($response, 403);
    }

    /**
     * Validation error response
     *
     * @param array $errors
     * @param string $message
     * @return \Illuminate\Http\JsonResponse
     */
    protected function validationErrorResponse(array $errors, string $message = 'Validation failed'): \Illuminate\Http\JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => $message,
            'errors' => $errors
        ], 422);
    }

    /**
     * Log and return error response
     *
     * @param \Exception $e
     * @param string $context
     * @param array $extraData
     * @return \Illuminate\Http\JsonResponse
     */
    protected function logAndReturnError(\Exception $e, string $context, array $extraData = []): \Illuminate\Http\JsonResponse
    {
        Log::error($context, array_merge([
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ], $extraData));
        
        return $this->errorResponse($e->getMessage());
    }
}
