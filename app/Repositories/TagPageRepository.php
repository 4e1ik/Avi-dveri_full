<?php

namespace App\Repositories;

use App\Enums\ProductPerPageEnum;
use App\Models\MetaTag;
use App\Models\MetaTemplateProduct;
use App\Models\Tag;
use App\Support\TagPages;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class TagPageRepository
{
    public function hasPage(string $slug): bool
    {
        return TagPages::hasPage($slug);
    }

    public function hasActiveProducts(Tag $tag): bool
    {
        return $tag->products()->where('active', true)->exists();
    }

    public function catalogTags(): Collection
    {
        return Tag::query()
            ->visible()
            ->withAssignedActiveProducts()
            ->orderBy('name')
            ->get()
            ->filter(fn (Tag $tag) => $this->hasPage($tag->slug))
            ->values();
    }

    public function paginatedProducts(Tag $tag): LengthAwarePaginator
    {
        return $tag->products()
            ->where('active', true)
            ->with(['images', 'door', 'fitting', 'manufacturer'])
            ->latest()
            ->paginate(ProductPerPageEnum::DEFAULT->value);
    }

    public function metaBySlug(string $slug): ?MetaTag
    {
        return MetaTag::query()->where('slug', $slug)->first();
    }

    public function tagsWithPages(): Collection
    {
        return Tag::query()
            ->orderBy('name')
            ->get()
            ->filter(fn (Tag $tag) => $this->hasPage($tag->slug))
            ->values();
    }

    public function tagMetaTemplate(): MetaTemplateProduct
    {
        return MetaTemplateProduct::query()->firstOrCreate(
            ['productType' => 'tag'],
            [
                'type' => null,
                'function' => null,
                'material' => null,
                'titleTemplate' => '',
                'descriptionTemplate' => '',
            ]
        );
    }
}
