<?php

use App\Http\Controllers\avi_dveri\admin\AdminController;
use App\Http\Controllers\avi_dveri\admin\LoginController;
use App\Http\Controllers\avi_dveri\admin\MetaTagsPageController;
use App\Http\Controllers\avi_dveri\admin\ManufacturerController;
use App\Http\Controllers\avi_dveri\admin\MetaTagsProductController;
use App\Http\Controllers\avi_dveri\admin\ProductController;
use App\Http\Controllers\avi_dveri\admin\RegisterController;
use App\Http\Controllers\avi_dveri\admin\ReviewController;
use App\Http\Controllers\avi_dveri\admin\TagController as AdminTagController;
use App\Http\Controllers\avi_dveri\ReviewController as PublicReviewController;
use App\Http\Controllers\avi_dveri\TagPageController;
use App\Http\Controllers\avi_dveri\DoorController;
use App\Http\Controllers\avi_dveri\FittingController;
use App\Http\Controllers\avi_dveri\MailController;
use App\Http\Controllers\avi_dveri\MainController;
use App\Http\Controllers\avi_dveri\PromotionsController;
use App\Http\Controllers\SitemapController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', [MainController::class, 'index'])->name('home');
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('index');
Route::get('/spasibo', function (Request $request){
    return view('includes.avi-dveri.thank_you', [
        'referrer' => $request->query('referrer', '/')
    ]);
})->name('thank-you');
Route::get('/oplata-dostavka', [MainController::class, 'payment_and_delivery'])->name('payment_and_delivery');
Route::get('/kontakty', [MainController::class, 'contacts'])->name('contacts');
Route::get('/o-kompanii', [MainController::class, 'about'])->name('about');
Route::get('/garantiya', [MainController::class, 'warranty'])->name('warranty');
Route::get('/akcii', [PromotionsController::class, 'index'])->name('promotions');
Route::get('/akcii/{slug}', [PromotionsController::class, 'index'])->name('promotions.tab');

Route::prefix('katalog')->group(function (){
    Route::get('/', [MainController::class, 'catalog'])->name('catalog');
    Route::get('/{head}/{direction}/{product}', [MainController::class, 'show_product'])->name('product_page');
    Route::prefix('furnitura')->group(function () {
        Route::get('/', [FittingController::class, 'fittings'])->name('fittings');

        Route::prefix('ekonom')->group(function () {
            Route::get('/', [FittingController::class, 'economy_fittings'])->name('economy_fittings');
        });

        Route::prefix('standart')->group(function () {
            Route::get('/', [FittingController::class, 'standard_fittings'])->name('standard_fittings');
        });

        Route::prefix('premium')->group(function () {
            Route::get('/', [FittingController::class, 'premium_fittings'])->name('premium_fittings');
        });
    });

    Route::prefix('mezhkomnatnye-dveri')->group(function () {
        Route::get('/', [DoorController::class, 'interior_doors'])->name('interior_doors');

        Route::prefix('ekoshpon')->group(function () {
            Route::get('/', [DoorController::class, 'eco_veneer_doors'])->name('eco_veneer_doors');
        });

        Route::prefix('polipropilen')->group(function () {
            Route::get('/', [DoorController::class, 'polypropylene_doors'])->name('polypropylene_doors');
        });

        Route::prefix('emal')->group(function () {
            Route::get('/', [DoorController::class, 'enamel_doors'])->name('enamel_doors');
        });

        Route::prefix('skrytye')->group(function () {
            Route::get('/', [DoorController::class, 'hidden_doors'])->name('hidden_doors');
        });

        Route::prefix('massiv')->group(function () {
            Route::get('/', [DoorController::class, 'solid_doors'])->name('solid_doors');
        });

        Route::prefix('eksimer')->group(function () {
            Route::get('/', [DoorController::class, 'eximer_doors'])->name('eximer_doors');
        });

        Route::prefix('flex-emal')->group(function () {
            Route::get('/', [DoorController::class, 'flex_enamel_doors'])->name('flex_enamel_doors');
        });

        Route::prefix('massiv-mdf')->group(function () {
            Route::get('/', [DoorController::class, 'solid_mdf_doors'])->name('solid_mdf_doors');
        });

        Route::prefix('mdf')->group(function () {
            Route::get('/', [DoorController::class, 'mdf_doors'])->name('mdf_doors');
        });

        Route::prefix('mdf-hdf')->group(function () {
            Route::get('/', [DoorController::class, 'mdf_hdf_doors'])->name('mdf_hdf_doors');
        });
    });

    Route::prefix('vhodnye-dveri')->group(function () {
        Route::get('/', [DoorController::class, 'entrance_doors'])->name('entrance_doors');

        Route::prefix('ulica')->group(function () {
            Route::get('/', [DoorController::class, 'street_doors'])->name('street_doors');
        });

        Route::prefix('kvartira')->group(function () {
            Route::get('/', [DoorController::class, 'apartment_doors'])->name('apartment_doors');
        });

        Route::prefix('termorazryv')->group(function () {
            Route::get('/', [DoorController::class, 'thermal_break_doors'])->name('thermal_break_doors');
        });
    });

    Route::get('/{tag}', [TagPageController::class, 'show'])->name('tags.show');
});

Route::post('/send_mail', [MailController::class, 'send'])->name('send_mail');
Route::post('/reviews', [PublicReviewController::class, 'store'])->name('reviews.store');

Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/login', [LoginController::class, 'login']);

Route::get('/registration', [RegisterController::class, 'index'])->name('registration');
Route::post('/registration', [RegisterController::class, 'registration'])->name('save');

Route::get('/logout', [LoginController::class, 'logout'])->name('logout');

Route::middleware('auth')->where([])->prefix('admin')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('admin');
    Route::get('/admin_fittings', [AdminController::class, 'fittings'])->name('admin_fittings');
    Route::get('/entrance_doors', [AdminController::class, 'entrance_doors'])->name('admin_entrance_doors');
    Route::get('/interior_doors', [AdminController::class, 'interior_doors'])->name('admin_interior_doors');

    Route::prefix('meta')->name('admin_meta_')->group(function () {
        Route::prefix('products')->group(function () {
            Route::get('/', [MetaTagsProductController::class, 'products'])->name('products');
            Route::get('/template/edit', [MetaTagsProductController::class, 'editProductTemplate'])->name('product_template_edit');
            Route::put('/template/{metaTemplateProduct}/update', [MetaTagsProductController::class, 'updateProductTemplate'])->name('product_template_update');
            Route::get('/tags/edit', [MetaTagsProductController::class, 'editTagTemplate'])->name('tag_template_edit');
            Route::put('/tags/{metaTemplateProduct}/update', [MetaTagsProductController::class, 'updateTagTemplate'])->name('tag_template_update');
        });
        Route::prefix('pages')->group(function () {
            Route::get('/', [MetaTagsPageController::class, 'pages'])->name('pages');
            Route::get('/edit', [MetaTagsPageController::class, 'editPageTemplate'])->name('page_template_edit');
            Route::put('/update', [MetaTagsPageController::class, 'updatePageTemplate'])->name('page_template_update');
        });
    });

    Route::prefix('manufacturers')->group(function () {
        Route::get('/{type}', [ManufacturerController::class, 'index'])->name('manufacturers');
        Route::get('/create/{type}', [ManufacturerController::class, 'create'])->name('create_manufacturer');
        Route::post('/store', [ManufacturerController::class, 'store'])->name('store_manufacturer');
        Route::get('/{manufacturer}/edit', [ManufacturerController::class, 'edit'])->name('edit_manufacturer');
        Route::put('/{manufacturer}', [ManufacturerController::class, 'update'])->name('update_manufacturer');
        Route::delete('/{manufacturer}', [ManufacturerController::class, 'destroy'])->name('destroy_manufacturer');
    });

    Route::get('/reviews', [ReviewController::class, 'index'])->name('reviews');
    Route::patch('/reviews/{review}/hide', [ReviewController::class, 'hide'])->name('reviews.hide');
    Route::patch('/reviews/{review}/restore', [ReviewController::class, 'restore'])->name('reviews.restore');

    Route::get('/tags', [AdminTagController::class, 'index'])->name('admin_tags');
    Route::get('/tags/create', [AdminTagController::class, 'create'])->name('admin_tags.create');
    Route::post('/tags', [AdminTagController::class, 'store'])->name('admin_tags.store');
    Route::get('/tags/{tag}/edit', [AdminTagController::class, 'edit'])->name('admin_tags.edit');
    Route::put('/tags/{tag}', [AdminTagController::class, 'update'])->name('admin_tags.update');
    Route::patch('/tags/{tag}/toggle-visibility', [AdminTagController::class, 'toggleVisibility'])->name('admin_tags.toggle_visibility');
    Route::delete('/tags/{tag}', [AdminTagController::class, 'destroy'])->name('admin_tags.destroy');

    Route::resource('products', ProductController::class)->except(['create', 'index', 'show']);
    Route::get('/products/create/{type}', [ProductController::class, 'create'])->name('products.create');
});