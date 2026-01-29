<?php

namespace App\Services\Interfaces;

use App\Models\Product;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface IProductService
{
     public function getAllProducts(?int $perPage = null): Collection|LengthAwarePaginator;
    
    public function getProductById(int $id): ?Product;
    
    public function createProduct(array $data): Product;
    
    public function updateProduct(Product $product, array $data): Product;
    
    public function deleteProduct(Product $product): bool;
    
    public function searchProducts(string $search): Collection;
}