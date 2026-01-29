<?php

namespace App\Services;

use App\Models\Product;
use App\Services\Interfaces\IProductService;
use App\Services\Interfaces\IImageUploadService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Exception;

class ProductService implements IProductService
{
    protected IImageUploadService $imageService;

    public function __construct(IImageUploadService $imageService)
    {
        $this->imageService = $imageService;
    }

  public function getAllProducts(?int $perPage = null): Collection|LengthAwarePaginator
{
    try {
    
        $query = Product::where('is_active', true)
            ->orderBy('created_at', 'desc');

        return $perPage ? $query->paginate($perPage) : $query->get();
        
    } catch (Exception $e) {
        Log::error('Error al obtener productos: ' . $e->getMessage());
        throw new Exception('No se pudieron obtener los productos');
    }
}

    public function getProductById(int $id): ?Product
    {
        try {
            return Product::findOrFail($id);
        } catch (Exception $e) {
            Log::error('Error al obtener producto: ' . $e->getMessage());
            throw new Exception('Producto no encontrado');
        }
    }

    public function createProduct(array $data): Product
    {
        try {
            if (isset($data['image']) && $data['image'] instanceof UploadedFile) {
                $data['image'] = $this->imageService->upload($data['image']);
            }

            return Product::create($data);
        } catch (Exception $e) {
            Log::error('Error al crear producto: ' . $e->getMessage());
            throw new Exception('No se pudo crear el producto');
        }
    }

    public function updateProduct(Product $product, array $data): Product
    {
        try {
            if (isset($data['image']) && $data['image'] instanceof UploadedFile) {
                $data['image'] = $this->imageService->update($data['image'], $product->image);
            }

            $product->update($data);
            return $product->fresh();
        } catch (Exception $e) {
            Log::error('Error al actualizar producto: ' . $e->getMessage());
            throw new Exception('No se pudo actualizar el producto');
        }
    }

   public function deleteProduct(Product $product): bool
{
    try {
     
        $product->update(['is_active' => false]);
        
        return true;
    } catch (Exception $e) {
        Log::error('Error al desactivar producto: ' . $e->getMessage());
        throw new Exception('No se pudo desactivar el producto');
    }
}

    public function searchProducts(string $search): Collection
    {
        try {
            return Product::where('name', 'LIKE', "%{$search}%")
                ->orWhere('description', 'LIKE', "%{$search}%")
                ->orWhere('category', 'LIKE', "%{$search}%")
                ->orderBy('created_at', 'desc')
                ->get();
        } catch (Exception $e) {
            Log::error('Error al buscar productos: ' . $e->getMessage());
            throw new Exception('Error en la búsqueda');
        }
    }
}