<?php

declare(strict_types=1);

namespace App\Repositories\Api;

use App\DTO\Api\GetAdminProductDTO;
use App\DTO\Api\GetAdminProductsDTO;
use App\Models\Product;
use Illuminate\Support\Collection;

class AdminProductRepository
{
    public function getAdminProducts(GetAdminProductsDTO $dto): Collection
    {
        $category = $dto->category;
        $type = $dto->type;

        $products = Product::select('id', 'title', 'price', 'active')
            ->where('category', $category);
        if ($category === 'door' && $type) {
            $products->whereHas('door', fn ($q) => $q->where('type', $type));
        }
        return $products->latest()->get();
    }

    public function getAdminProductById(GetAdminProductDTO $dto): Product
    {
        return Product::where('id', $dto->productId)->with(['fitting', 'door', 'images'])->first();
    }
}