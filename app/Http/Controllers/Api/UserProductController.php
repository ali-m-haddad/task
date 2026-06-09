<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\BaseApiController;
use App\Http\Requests\AssignProductRequest;
use App\Http\Resources\ProductResource;
use App\Repositories\ProductRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserProductController extends BaseApiController
{
    private ProductRepository $productRepository;

    public function __construct(ProductRepository $productRepository)
    {
        $this->productRepository = $productRepository;
    }

    public function assign(AssignProductRequest $request): JsonResponse
    {
        $this->productRepository->assignToUser(
            (int) $request->input('user_id'),
            $request->input('product_ids'),
        );

        return $this->sendEmptyResponse('Products assigned successfully.');
    }

    public function mine(Request $request): JsonResponse
    {
        $perPage = (int) $request->input('per_page', 10);

        $products = $this->productRepository->paginateAssignedToUser($request->user()->id, $perPage);

        return $this->sendResponse($this->paginate($products, ProductResource::class), 'Products retrieved successfully.');
    }

    public function index(Request $request, int $userId): JsonResponse
    {
        $perPage = (int) $request->input('per_page', 10);

        $products = $this->productRepository->paginateAssignedToUser($userId, $perPage);

        return $this->sendResponse($this->paginate($products, ProductResource::class), 'Products retrieved successfully.');
    }
}
