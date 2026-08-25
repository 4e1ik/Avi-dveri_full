<?php

declare(strict_types=1);

namespace App\Services;

use App\Helpers\ProductUrlHelper;
use App\Models\Product;
use App\Models\Review;

class ProductSchemaService
{
    public function product(Product $product): array
    {
        $url = ProductUrlHelper::url($product);
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'Product',
            'name' => $product->title,
        ];

        $description = $this->plainText($product->description);
        if ($description !== '') {
            $schema['description'] = $description;
        }

        $images = $this->imageUrls($product);
        if ($images !== []) {
            $schema['image'] = $images;
        }

        if ($url !== null) {
            $schema['url'] = $url;
        }

        if ($product->manufacturer?->name) {
            $schema['brand'] = [
                '@type' => 'Brand',
                'name' => $product->manufacturer->name,
            ];
        }

        $offers = $this->offers($product, $url);
        if ($offers !== null) {
            $schema['offers'] = $offers;
        }

        $reviews = $this->visibleReviews($product);
        if ($reviews->isNotEmpty()) {
            $schema['aggregateRating'] = [
                '@type' => 'AggregateRating',
                'ratingValue' => round((float) $reviews->avg('rating'), 2),
                'reviewCount' => $reviews->count(),
                'bestRating' => 5,
                'worstRating' => 1,
            ];
            $schema['review'] = $reviews
                ->map(fn (Review $review): array => [
                    '@type' => 'Review',
                    'author' => [
                        '@type' => 'Person',
                        'name' => $review->name,
                    ],
                    'datePublished' => $review->created_at?->toDateString(),
                    'reviewBody' => $review->comment,
                    'reviewRating' => [
                        '@type' => 'Rating',
                        'ratingValue' => $review->rating,
                        'bestRating' => 5,
                        'worstRating' => 1,
                    ],
                ])
                ->all();
        }

        return $schema;
    }

    public function breadcrumbs(Product $product): array
    {
        $items = [
            ['name' => 'Главная', 'url' => route('home')],
            ['name' => 'Каталог', 'url' => route('catalog')],
        ];

        if ($product->category === 'door' && $product->door) {
            if ($product->door->type === 'interior') {
                $items[] = ['name' => 'Межкомнатные двери', 'url' => route('interior_doors')];
                $materials = array_map(
                    static fn (array $material): string => $material['route'],
                    config('door_materials')
                );
                $route = $materials[$product->door->material] ?? null;
                if ($route !== null) {
                    $items[] = ['name' => $product->door->material, 'url' => route($route)];
                }
            } else {
                $items[] = ['name' => 'Входные двери', 'url' => route('entrance_doors')];
                $functions = [
                    'Квартира' => 'apartment_doors',
                    'Улица' => 'street_doors',
                    'Терморазрыв' => 'thermal_break_doors',
                ];
                $route = $functions[$product->door->function] ?? null;
                if ($route !== null) {
                    $items[] = ['name' => $product->door->function, 'url' => route($route)];
                }
            }
        } elseif ($product->category === 'fitting' && $product->fitting) {
            $items[] = ['name' => 'Фурнитура', 'url' => route('fittings')];
            $functions = [
                'Эконом' => 'economy_fittings',
                'Стандарт' => 'standard_fittings',
                'Премиум' => 'premium_fittings',
            ];
            $route = $functions[$product->fitting->function] ?? null;
            if ($route !== null) {
                $items[] = ['name' => $product->fitting->function, 'url' => route($route)];
            }
        }

        $items[] = [
            'name' => $product->title,
            'url' => ProductUrlHelper::url($product),
        ];

        $list = [];
        foreach ($items as $index => $item) {
            $entry = [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'name' => $item['name'],
            ];
            if (!empty($item['url'])) {
                $entry['item'] = $item['url'];
            }
            $list[] = $entry;
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => $list,
        ];
    }

    private function visibleReviews(Product $product)
    {
        if ($product->relationLoaded('reviews')) {
            return $product->reviews
                ->filter(fn (Review $review): bool => !$review->is_hidden)
                ->values();
        }

        return $product->reviews()->visible()->get();
    }

    private function offers(Product $product, ?string $url): ?array
    {
        $prices = $this->collectPrices($product);
        if ($prices === []) {
            return null;
        }

        $offer = [
            'priceCurrency' => $product->currency ?: 'BYN',
            'availability' => $product->availability
                ? 'https://schema.org/InStock'
                : 'https://schema.org/PreOrder',
            'itemCondition' => 'https://schema.org/NewCondition',
            'seller' => [
                '@type' => 'Organization',
                'name' => 'АВИ-двери',
            ],
        ];

        if ($url !== null) {
            $offer['url'] = $url;
        }

        $min = min($prices);
        $max = max($prices);

        if ($min === $max) {
            return [
                '@type' => 'Offer',
                'price' => $min,
            ] + $offer;
        }

        return [
            '@type' => 'AggregateOffer',
            'lowPrice' => $min,
            'highPrice' => $max,
            'offerCount' => count($prices),
        ] + $offer;
    }

    /**
     * @return list<float>
     */
    private function collectPrices(Product $product): array
    {
        $prices = [];

        foreach ([$product->price, $product->price_per_set] as $price) {
            $numeric = $this->numericPrice($price);
            if ($numeric !== null) {
                $prices[] = $numeric;
            }
        }

        foreach ($product->images as $image) {
            foreach ([$image->price, $image->price_per_set] as $price) {
                $numeric = $this->numericPrice($price);
                if ($numeric !== null) {
                    $prices[] = $numeric;
                }
            }
        }

        return array_values(array_unique($prices));
    }

    private function numericPrice(mixed $price): ?float
    {
        if ($price === null || $price === '') {
            return null;
        }

        $numeric = (float) $price;

        return $numeric > 0 ? $numeric : null;
    }

    /**
     * @return list<string>
     */
    private function imageUrls(Product $product): array
    {
        $urls = [];

        foreach ($product->images as $image) {
            if (empty($image->image)) {
                continue;
            }
            $urls[] = asset('storage/' . $image->image);
        }

        return $urls;
    }

    private function plainText(?string $html): string
    {
        $text = html_entity_decode(strip_tags((string) $html), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = preg_replace('/\s+/u', ' ', $text) ?? $text;

        return trim($text);
    }
}
