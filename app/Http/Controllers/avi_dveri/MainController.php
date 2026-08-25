<?php

namespace App\Http\Controllers\avi_dveri;

use App\Http\Controllers\Controller;
use App\Models\MetaTag;
use App\Models\Product;
use App\Repositories\ProductRepository;
use App\Services\ProductSchemaService;

class MainController extends Controller
{
    public function __construct(
        public ProductRepository $productRepository,
        public ProductSchemaService $productSchemaService,
    ){}

    function index()
    {
        $meta = MetaTag::where('slug', 'home')->first();
        $products = Product::whereIn('active', [1])
            ->with(['door', 'fitting', 'manufacturer'])
            ->whereJsonContains('label', 'hit')
            ->inRandomOrder()
            ->get();

        $metaTitle = $meta?->meta_title;
        $metaDescription = $meta?->meta_description;
        return view('avi-dveri.avi-dveri.index', compact('products', 'metaTitle', 'metaDescription'));
    }

    function catalog()
    {
        $meta = MetaTag::where('slug', 'katalog')->first();
        $metaTitle = $meta?->meta_title;
        $metaDescription = $meta?->meta_description;
        return view('avi-dveri.avi-dveri.catalog', compact('metaTitle', 'metaDescription'));
    }

    function payment_and_delivery()
    {
        $meta = MetaTag::where('slug', 'oplata-dostavka')->first();
        $metaTitle = $meta?->meta_title;
        $metaDescription = $meta?->meta_description;
        return view('avi-dveri.avi-dveri.payment_and_delivery', compact('metaTitle', 'metaDescription'));
    }

    function contacts()
    {
        $meta = MetaTag::where('slug', 'kontakty')->first();
        $metaTitle = $meta?->meta_title;
        $metaDescription = $meta?->meta_description;
        return view('avi-dveri.avi-dveri.contacts', compact('metaTitle', 'metaDescription'));
    }

    function about()
    {
        $meta = MetaTag::where('slug', 'o-kompanii')->first();
        $metaTitle = $meta?->meta_title;
        $metaDescription = $meta?->meta_description;
        return view('avi-dveri.avi-dveri.about', compact('metaTitle', 'metaDescription'));
    }

    function warranty()
    {
        $meta = MetaTag::where('slug', 'garantiya')->first();
        $metaTitle = $meta?->meta_title;
        $metaDescription = $meta?->meta_description;
        return view('avi-dveri.avi-dveri.warranty', compact('metaTitle', 'metaDescription'));
    }

    function show_product($head, $direction, Product $product)
    {
        $product->loadMissing([
            'manufacturer',
            'images',
            'door',
            'fitting',
            'reviews' => fn ($q) => $q->visible(),
        ]);

        $metaTitle = $product->meta_title;
        $metaDescription = $product->meta_description;
        $productSchema = $this->productSchemaService->product($product);
        $breadcrumbSchema = $this->productSchemaService->breadcrumbs($product);

        if ($product->category == 'door'){
            $colors = add_doors_colors();
        } else {
            $colors = add_fittings_colors();
        }

        $similarProducts = $this->productRepository->similarProducts(
            productType:    $product->category,
            function:       $product->{$product->category}->function,
            type:           $product->{$product->category}->type,
            material:       $product->{$product->category}->material,
            product:        $product,
        );

        return view('avi-dveri.avi-dveri.product_page', compact(
            'product',
            'similarProducts',
            'colors',
            'metaTitle',
            'metaDescription',
            'productSchema',
            'breadcrumbSchema',
        ));
    }

}
