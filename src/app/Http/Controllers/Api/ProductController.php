<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Request\ProductRequest;
use App\Http\Resources\ProductResource;
use App\Services\Interfaces\IProductService;
use App\Helpers\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Exception;

class ProductController extends Controller
{
    protected IProductService $productService;

    public function __construct(IProductService $productService)
    {
        $this->productService = $productService;
    }

    public function index(Request $request): JsonResponse
    {
        try {
            $perPage = $request->get('per_page', 20);
            $products = $this->productService->getAllProducts($perPage);

            return ApiResponse::success(
                ProductResource::collection($products),
                'Productos obtenidos exitosamente'
            );
        } catch (Exception $e) {
            return ApiResponse::error('Error al obtener productos: ' . $e->getMessage());
        }
    }

   public function store(ProductRequest $request): JsonResponse
{
    try {
        $data = $request->validated();

        
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image');
        }

        $product = $this->productService->createProduct($data);

        return ApiResponse::success(
            new ProductResource($product),
            'Producto creado exitosamente',
            201
        );
    } catch (Exception $e) {
        return ApiResponse::error('Error al crear producto: ' . $e->getMessage());
    }
}

    public function show(int $id): JsonResponse
    {
        try {
            $product = $this->productService->getProductById($id);

            return ApiResponse::success(
                new ProductResource($product),
                'Producto obtenido exitosamente'
            );
        } catch (Exception $e) {
            return ApiResponse::notFound('Producto no encontrado');
        }
    }

   public function update(ProductRequest $request, int $id): JsonResponse
{
    try {
        $product = $this->productService->getProductById($id);
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image');
        }

        $updatedProduct = $this->productService->updateProduct($product, $data);

        return ApiResponse::success(
            new ProductResource($updatedProduct),
            'Producto actualizado exitosamente'
        );
    } catch (Exception $e) {
        return ApiResponse::error('Error al actualizar producto: ' . $e->getMessage());
    }
}


    public function destroy(int $id): JsonResponse
    {
        try {
            $product = $this->productService->getProductById($id);
            $this->productService->deleteProduct($product);

            return ApiResponse::success(
                null,
                'Producto desactivado exitosamente'
            );
        } catch (Exception $e) {
            return ApiResponse::error('Error al desactivar producto: ' . $e->getMessage());
        }
    }

    public function search(Request $request): JsonResponse
    {
        try {
            $search = $request->get('query', '');
            $products = $this->productService->searchProducts($search);

            return ApiResponse::success(
                ProductResource::collection($products),
                'Búsqueda completada'
            );
        } catch (Exception $e) {
            return ApiResponse::error('Error en la búsqueda: ' . $e->getMessage());
        }
    }

    public function toggleActive(int $id): JsonResponse
    {
        try {
            $product = $this->productService->getProductById($id);
            $updatedProduct = $this->productService->toggleActive($product);

            return ApiResponse::success(
                new ProductResource($updatedProduct),
                'Estado del producto actualizado'
            );
        } catch (Exception $e) {
            return ApiResponse::error('Error al cambiar estado: ' . $e->getMessage());
        }
    }
}