<?php

namespace App\Services;

use App\Models\MetaTag;
use App\Models\MetaTemplateProduct;
use App\Models\Tag;
use App\Repositories\TagPageRepository;
use App\Support\TagPages;
use App\Traits\MetaTagPaginateTrait;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\URL;
use Illuminate\View\View;

class TagPageService
{
    use MetaTagPaginateTrait;

    public function __construct(
        public TagPageRepository $tagPageRepository,
        public ProductService $productService,
    ) {}

    public function catalogTags()
    {
        return $this->tagPageRepository->catalogTags();
    }

    public function hasPage(string $slug): bool
    {
        return $this->tagPageRepository->hasPage($slug);
    }

    public function show(Tag $tag): View
    {
        if (
            !$tag->is_visible
            || !$this->tagPageRepository->hasPage($tag->slug)
            || !$this->tagPageRepository->hasActiveProducts($tag)
        ) {
            abort(404);
        }

        $products = $this->tagPageRepository->paginatedProducts($tag);

        [$start, $end, $totalCount] = array_values(
            $this->productService->productsCounter($products)
        );

        $page = $products->currentPage();
        if ($page > 1) {
            $metaTitle = $this->metaTitle(page: $page);
            $metaDescription = $this->metaDescription(page: $page);
        } else {
            $meta = $this->tagPageRepository->metaBySlug($tag->slug);
            $metaTitle = $meta?->meta_title;
            $metaDescription = $meta?->meta_description;
        }

        $canonicalUrl = URL::to(route('tags.show', $tag));
        $activeTagSlug = $tag->slug;

        return view(TagPages::viewName($tag->slug), compact(
            'tag',
            'products',
            'start',
            'end',
            'totalCount',
            'activeTagSlug',
            'metaTitle',
            'metaDescription',
            'canonicalUrl',
        ));
    }

    /**
     * @param  array<int, array{name: string, slug: string}>  $tags
     * @return array{created: int, skipped: int}
     */
    public function generateMissingPages(array $tags): array
    {
        File::ensureDirectoryExists(TagPages::directoryPath());

        $created = 0;
        $skipped = 0;

        foreach ($tags as $tag) {
            if ($this->tagPageRepository->hasPage($tag['slug'])) {
                $skipped++;
                continue;
            }

            File::put(TagPages::filePath($tag['slug']), $this->bladeContents($tag['name']));
            $created++;
        }

        return compact('created', 'skipped');
    }

    public function applyMetaTemplate(
        MetaTemplateProduct $template,
        string $titleTemplate,
        string $descriptionTemplate,
    ): void {
        DB::transaction(function () use ($template, $titleTemplate, $descriptionTemplate) {
            $template->update([
                'titleTemplate' => $titleTemplate,
                'descriptionTemplate' => $descriptionTemplate,
            ]);

            foreach ($this->tagPageRepository->tagsWithPages() as $tag) {
                MetaTag::query()->updateOrCreate(
                    ['slug' => $tag->slug],
                    [
                        'meta_title' => str_replace(['{name}', '{title}'], $tag->name, $titleTemplate),
                        'meta_description' => str_replace(['{name}', '{title}'], $tag->name, $descriptionTemplate),
                    ]
                );
            }
        });
    }

    private function bladeContents(string $name): string
    {
        $safeName = htmlspecialchars($name, ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return <<<BLADE
@extends('layouts.avi-dveri.avi-dveri')

@section('content')
    <div class="heading-banner-area overlay-bg">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="heading-banner">
                        <div class="heading-banner-title">
                            <h1>{$safeName}</h1>
                        </div>
                        <div class="breadcumbs pb-15">
                            <ul>
                                <li><a href="{{ route('home') }}">Главная</a></li>
                                <li><a href="{{ route('catalog') }}">Каталог</a></li>
                                <li>{$safeName}</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('includes.avi-dveri.tag_page_body')
@endsection

@push('scripts')
    <script src="{{ asset('/avi-dveri_assets/avi-dveri/js/tags.js') }}" defer></script>
@endpush

BLADE;
    }
}
