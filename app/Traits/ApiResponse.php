<?php

namespace App\Traits;

use App\Support\ApiPagination;
use Illuminate\Http\JsonResponse;
use Illuminate\Pagination\LengthAwarePaginator;

trait ApiResponse
{
    /**
     * Core Success Response
     */
    protected function success(mixed $data, string $message = 'Success', int $code = 200): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'message' => $message,
            'data' => $data,
        ], $code);
    }

    /**
     * Success Response with Pagination Metadata
     */
    protected function paginate(
        LengthAwarePaginator $paginator,
        string $resourceClass,
        string $message = 'Success'
    ): JsonResponse {

        // Transform the items using your Resource class
        $resources = $resourceClass::collection($paginator->items());

        return response()->json([
            'status' => 'success',
            'message' => $message,
            'data' => $resources,
            'meta' => ApiPagination::make($paginator),
        ]);
    }

    /**
     * Core Error Response
     */
    protected function error(string $message, int $code, mixed $errors = null): JsonResponse
    {
        return response()->json([
            'status' => 'error',
            'message' => $message,
            'errors' => $errors, // Useful for validation arrays
        ], $code);
    }
}
