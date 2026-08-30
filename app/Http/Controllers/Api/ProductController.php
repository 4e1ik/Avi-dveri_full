<?php

namespace App\Http\Controllers\Api;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Throwable;

class ProductController extends Controller
{
    public function entranceDoors(): JsonResponse
    {
        return $this->listDoors('entrance');
    }

    public function interiorDoors(): JsonResponse
    {
        return $this->listDoors('interior');
    }

    public function fittings(): JsonResponse
    {
        try {
            $products = Product::query()
                ->where('category', 'fitting')
                ->with('fitting')
                ->get(['id', 'slug', 'title', 'description', 'price', 'label', 'active'])
                ->map(fn (Product $product) => [
                    'id' => $product->id,
                    'slug' => $product->slug,
                    'title' => $product->title,
                    'description' => $product->description,
                    'price' => $product->price,
                    'label' => $product->label,
                    'active' => (bool) $product->active,
                ]);

            return ApiResponse::success($products);
        } catch (Throwable $error) {
            return ApiResponse::error($error);
        }
    }

    private function listDoors(string $type): JsonResponse
    {
        try {
            $products = Product::query()
                ->where('category', 'door')
                ->whereHas('door', fn ($query) => $query->where('type', $type))
                ->get(['id', 'slug', 'title', 'price', 'label', 'active'])
                ->map(fn (Product $product) => [
                    'id' => $product->id,
                    'slug' => $product->slug,
                    'title' => $product->title,
                    'price' => $product->price,
                    'label' => $product->label,
                    'active' => (bool) $product->active,
                ]);

            return ApiResponse::success($products);
        } catch (Throwable $error) {
            return ApiResponse::error($error);
        }
    }
}
