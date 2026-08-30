<?php

namespace App\Http\Controllers\avi_dveri\admin\Api;

use App\DTO\Api\GetAdminProductDTO;
use App\DTO\Api\GetAdminProductsDTO;
use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\GetAdminProductRequest;
use App\Http\Requests\Api\GetAdminProductsRequest;
use App\Repositories\Api\AdminProductRepository;
use Illuminate\Http\JsonResponse;
use Throwable;

class AdminProductController extends Controller
{
    public function getAdminProducts(GetAdminProductsRequest $request, AdminProductRepository $repository): JsonResponse
    {
        try {
            return ApiResponse::success($repository->getAdminProducts(new GetAdminProductsDTO(
                category: $request->input('category'),
                type:     $request->input('type'),
            )));
        } catch (Throwable $error) {
            return ApiResponse::error($error);
        }
    }

    public function getAdminProduct(GetAdminProductRequest $request, AdminProductRepository $repository): JsonResponse
    {
        try {
            return ApiResponse::success($repository->getAdminProductById(new GetAdminProductDTO(
                productId: $request->input('productId')
            )));
        } catch (Throwable $error) {
            return ApiResponse::error($error);
        }
    }
}
