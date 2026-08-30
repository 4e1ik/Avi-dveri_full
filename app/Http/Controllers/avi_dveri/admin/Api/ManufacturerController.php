<?php

namespace App\Http\Controllers\avi_dveri\admin\Api;

use App\DTO\Manufacturer\CreateManufacturerDTO;
use App\DTO\Manufacturer\UpdateManufacturerDTO;
use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\CreateManufacturerRequest;
use App\Http\Requests\UpdateManufacturerRequest;
use App\Models\Manufacturer;
use App\Repositories\ManufacturerRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Throwable;

class ManufacturerController extends Controller
{
    public function __construct(
        public ManufacturerRepository $manufacturerRepository,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'type' => 'required|in:door,fitting,general',
        ]);

        try {
            $manufacturers = Manufacturer::query()
                ->where('type', $validated['type'])
                ->withCount('products')
                ->orderBy('name')
                ->get()
                ->map(fn (Manufacturer $manufacturer) => $this->toArray($manufacturer));

            return ApiResponse::success($manufacturers);
        } catch (Throwable $error) {
            return ApiResponse::error($error);
        }
    }

    public function show(Manufacturer $manufacturer): JsonResponse
    {
        try {
            $manufacturer->loadCount('products');

            return ApiResponse::success($this->toArray($manufacturer));
        } catch (Throwable $error) {
            return ApiResponse::error($error);
        }
    }

    public function store(CreateManufacturerRequest $request): JsonResponse
    {
        try {
            $dto = new CreateManufacturerDTO(
                name: $request->input('name'),
                slug: $this->resolveSlug($request->input('slug'), $request->input('name')),
                type: $request->input('type') ?: 'general',
                active: $request->boolean('active'),
            );

            $manufacturer = $this->manufacturerRepository->create(
                name: $dto->name,
                slug: $dto->slug,
                type: $dto->type ?? 'general',
                active: $dto->active,
            );
            $manufacturer->loadCount('products');

            return ApiResponse::success($this->toArray($manufacturer));
        } catch (Throwable $error) {
            return ApiResponse::error($error);
        }
    }

    public function update(UpdateManufacturerRequest $request, Manufacturer $manufacturer): JsonResponse
    {
        try {
            $dto = new UpdateManufacturerDTO(
                name: $request->input('name'),
                slug: $this->resolveSlug($request->input('slug'), $request->input('name')),
                type: $request->input('type') ?: 'general',
                active: $request->boolean('active'),
                manufacturer: $manufacturer,
            );

            $manufacturer = $this->manufacturerRepository->update(
                name: $dto->name,
                slug: $dto->slug,
                type: $dto->type ?? 'general',
                active: $dto->active,
                manufacturer: $dto->manufacturer,
            );
            $manufacturer->loadCount('products');

            return ApiResponse::success($this->toArray($manufacturer));
        } catch (Throwable $error) {
            return ApiResponse::error($error);
        }
    }

    public function destroy(Manufacturer $manufacturer): JsonResponse
    {
        try {
            $this->manufacturerRepository->destroy(manufacturer: $manufacturer);

            return ApiResponse::success(['id' => $manufacturer->id]);
        } catch (Throwable $error) {
            return ApiResponse::error($error);
        }
    }

    private function resolveSlug(?string $slug, string $name): string
    {
        return $slug ?: Str::slug($name);
    }

    private function toArray(Manufacturer $manufacturer): array
    {
        return [
            'id' => $manufacturer->id,
            'name' => $manufacturer->name,
            'slug' => $manufacturer->slug,
            'type' => $manufacturer->type,
            'active' => (bool) $manufacturer->active,
            'products_count' => $manufacturer->products_count ?? 0,
        ];
    }
}
