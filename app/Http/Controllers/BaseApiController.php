<?php

namespace App\Http\Controllers;

class BaseApiController extends Controller
{

    public function sendResponse($result, $message, $code = 200)
    {
        return response()->json([
            'success' => true,
            'result' => $result,
            'message' => $message,
        ], $code);
    }

    public function sendEmptyResponse($message, $code = 200)
    {
        return response()->json([
            'success' => true,
            'message' => $message,
        ], $code);
    }

    public function sendError($message, $code = 404)
    {
        return response()->json([
            'success' => false,
            'message' => $message
        ], $code);
    }

    protected function paginate($paginator, string $resourceClass): array
    {
        return [
            'data' => $resourceClass::collection($paginator),
            'pagination' => [
                'current_page' => $paginator->currentPage(),
                'per_page'     => $paginator->perPage(),
                'total'        => $paginator->total(),
                'last_page'    => $paginator->lastPage(),
            ],
        ];
    }
}
