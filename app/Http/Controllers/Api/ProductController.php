<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\BaseApiController;
use App\Http\Requests\ProductRequest;
use App\Http\Resources\ProductResource;
use App\Repositories\ProductRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends BaseApiController
{
    private ProductRepository $productRepository;

    public function __construct(ProductRepository $productRepository)
    {
        $this->productRepository = $productRepository;
    }

    public function index(Request $request): JsonResponse
    {
        $perPage = (int) $request->input('per_page', 10);

        $products = $this->productRepository->allWithPagination(page_size: $perPage);

        return $this->sendResponse($this->paginate($products, ProductResource::class), 'Products retrieved successfully.');
    }

    public function store(ProductRequest $request): JsonResponse
    {
        $data = $request->safe()->except('image');

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product = $this->productRepository->create($data);

        return $this->sendResponse(new ProductResource($product), 'Product created successfully.', 201);
    }

    public function show(int $id): JsonResponse
    {
        $product = $this->productRepository->findWith($id, ['assignedUsers']);

        if (! $product) {
            return $this->sendError('Product not found.', 404);
        }

        return $this->sendResponse(new ProductResource($product), 'Product retrieved successfully.');
    }

    public function update(ProductRequest $request, int $id): JsonResponse
    {
        $data = $request->safe()->except('image');

        if ($request->hasFile('image')) {
            $existing = $this->productRepository->find($id);
            if ($existing && $existing->image) {
                Storage::disk('public')->delete($existing->image);
            }
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product = $this->productRepository->update($data, $id);

        return $this->sendResponse(new ProductResource($product), 'Product updated successfully.');
    }

    public function destroy(int $id): JsonResponse
    {
        $product = $this->productRepository->find($id);

        if ($product && $product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $this->productRepository->delete($id);

        return $this->sendEmptyResponse('Product deleted successfully.');
    }
}
