<?php

namespace App\Repositories;

use App\Models\Manufacturer;
use Illuminate\Support\Facades\DB;

class ManufacturerRepository
{
    public function get(string $category)
    {
        return Manufacturer::where('active', 1)->whereIn('type', [$category, 'general'])->get();
    }

    public function create(
        string $name,
        string $slug,
        string $type,
        bool $active,
    ): Manufacturer {
        return DB::transaction(function () use ($name, $slug, $type, $active) {
            return Manufacturer::create([
                'name' => $name,
                'slug' => $slug,
                'type' => $type,
                'active' => $active,
            ]);
        });
    }

    public function update(
        string $name,
        string $slug,
        string $type,
        bool $active,
        Manufacturer $manufacturer
    ): Manufacturer {
        return DB::transaction(function () use ($name, $slug, $type, $active, $manufacturer) {
            $manufacturer->update([
                'name' => $name,
                'slug' => $slug,
                'type' => $type,
                'active' => $active,
            ]);

            return $manufacturer->refresh();
        });
    }

    public function destroy(Manufacturer $manufacturer): bool
    {
        return DB::transaction(function () use ($manufacturer) {
            $manufacturer->delete();
            return true;
        });
    }
}
