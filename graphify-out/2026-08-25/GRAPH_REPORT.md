# Graph Report - Avi-dveri_full  (2026-08-25)

## Corpus Check
- 361 files · ~65,530 words
- Verdict: corpus is large enough that graph structure adds value.

## Summary
- 1324 nodes · 1971 edges · 267 communities (190 shown, 77 thin omitted)
- Extraction: 99% EXTRACTED · 1% INFERRED · 0% AMBIGUOUS · INFERRED: 13 edges (avg confidence: 0.8)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `1aa899bc`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- Illuminate\Http\Request
- MetaTag
- User
- Manufacturer
- Illuminate\Database\Eloquent\Builder
- ApiResponse
- MetaTemplateProduct
- Review
- ImageService
- FeedbackMail
- Filter API v2
- TagPageService
- Product
- Illuminate\Foundation\Http\FormRequest
- ProductController
- Graphify — установка и обновление
- RouteServiceProvider
- Illuminate\Http\RedirectResponse
- composer.json
- scripts
- create_entrance_door.blade.php
- create_interior_door.blade.php
- edit_entrance_door.blade.php
- edit_interior_door.blade.php
- Illuminate\View\View
- StoreTagRequest
- Illuminate\Support\ServiceProvider
- files
- require
- require-dev
- TagPageRepository
- 2026_03_14_110247_add_slug_to_products_table.php
- RegisteredUserController.php
- CatalogFilterV2Service.php
- Illuminate\Support\Str
- Controller
- config
- product_page.blade.php
- create_fitting.blade.php
- edit_fitting.blade.php
- Kernel
- Handler
- avi-dveri/index.blade.php
- apartment_doors.blade.php
- entrance_doors/entrance_doors.blade.php
- street_doors.blade.php
- thermal_break_doors.blade.php
- eco_veneer_doors.blade.php
- enamel_doors.blade.php
- hidden_doors.blade.php
- interior_doors/interior_doors.blade.php
- solid_doors.blade.php
- avi-dveri/fittings/fittings.blade.php
- Illuminate\Database\Eloquent\Model
- UpdateManufacturerRequest
- eximer_doors.blade.php
- flex_enamel_doors.blade.php
- mdf_doors.blade.php
- mdf_hdf_doors.blade.php
- polypropylene_doors.blade.php
- solid_mdf_doors.blade.php
- economy_fittings.blade.php
- premium_fittings.blade.php
- standard_fittings.blade.php
- avi-dveri/products.blade.php
- TrustHosts
- DoorController.php
- README.md
- UserRequest
- AuthServiceProvider
- ExampleTest
- profile/edit.blade.php
- manufacturers/create.blade.php
- manufacturers/edit.blade.php
- index_door.blade.php
- index_fitting.blade.php
- index_general.blade.php
- ProductFilterDTO
- Kernel
- EncryptCookies
- PreventRequestsDuringMaintenance
- TrimStrings
- Tag
- ValidateSignature
- VerifyCsrfToken
- autoload-dev
- keywords
- Illuminate\Database\Migrations\Migration
- Illuminate\Database\Schema\Blueprint
- MetaPageRequest
- LoginRequest
- MetaTemplateProductRequest
- Illuminate\Support\Facades\Schema
- UpdateTagRequest
- PasswordResetLinkController.php
- Door
- StoreReviewRequest
- FittingRequest
- ProductService
- Fitting
- VerifyEmailController.php
- MailRequest
- CreatesApplication.php
- promotions.blade.php
- console.php
- avi-dveri.admin.partials.validation_errors
- includes.avi-dveri.callback-form-fields
- includes.avi-dveri.product_availability_styles
- layouts.navigation
- Google site verification
- page_edit.blade.php
- product_edit.blade.php
- tags/create.blade.php
- tags/edit.blade.php
- contacts.blade.php
- feedback-form.blade.php
- product_card_images.blade.php
- search.blade.php
- tag_page_body.blade.php
- logging.php
- sanctum.php
- baguette.blade.php
- contur.blade.php
- dinmar.blade.php
- dveri-kuhnyu.blade.php
- dveri-shumoizolyatsiey.blade.php
- dveri-tambur.blade.php
- dveri-vannuyu-tualet.blade.php
- dveri-vnutrennego-otkryvaniya.blade.php
- dveri-zerkalom.blade.php
- emalex.blade.php
- garda.blade.php
- geometrika.blade.php
- luxor.blade.php
- magnabel.blade.php
- metalyur.blade.php
- mezhkomnatnaya-dver-steklom.blade.php
- mezhkomnatnaya-gluhaya-dver.blade.php
- mezhkomnatnye-dveri-elporta.blade.php
- mezhkomnatnye-dveri-yurkas.blade.php
- ofisnye-dveri.blade.php
- pmts.blade.php
- promet.blade.php
- staller.blade.php
- stark.blade.php
- vhodnaya-dver-steklom.blade.php
- vhodnye-dveri-elporta.blade.php
- vhodnye-dveri-yurkas.blade.php
- vileyka.blade.php
- yuni.blade.php
- 2026_03_10_120000_add_slug_to_products_table.php
- SitemapController.php
- ImageRequest

## God Nodes (most connected - your core abstractions)
1. `Product` - 63 edges
2. `Controller` - 57 edges
3. `MetaTag` - 37 edges
4. `User` - 35 edges
5. `Tag` - 31 edges
6. `ProductService` - 29 edges
7. `Manufacturer` - 26 edges
8. `FilterRequest` - 25 edges
9. `DoorController` - 24 edges
10. `ProductRepository` - 24 edges

## Surprising Connections (you probably didn't know these)
- `Catalog query param disallows` --semantically_similar_to--> `Filter API v2`  [INFERRED] [semantically similar]
  public/robots.txt → docs/filter-api-v2.md
- `up()` --calls--> `Product`  [EXTRACTED]
  database/migrations/2026_03_10_120000_add_slug_to_products_table.php → app/Models/Product.php
- `Laravel paginator` --conceptually_related_to--> `Laravel`  [INFERRED]
  docs/filter-api-v2.md → README.md
- `up()` --calls--> `Product`  [EXTRACTED]
  database/migrations/2026_03_14_110247_add_slug_to_products_table.php → app/Models/Product.php
- `php-fpm` --conceptually_related_to--> `Laravel`  [INFERRED]
  docker-compose.yml → README.md

## Import Cycles
- None detected.

## Hyperedges (group relationships)
- **Local Docker application stack** — docker_compose_web, docker_compose_php_fpm, docker_compose_mysql, docker_compose_redis [EXTRACTED 1.00]
- **Filter API v2 response composition** — docs_filter_api_v2_filter_api_v2, docs_filter_api_v2_apiresponse, docs_filter_api_v2_laravel_paginator, docs_filter_api_v2_product_dto [EXTRACTED 1.00]

## Communities (267 total, 77 thin omitted)

### Community 0 - "Illuminate\Http\Request"
Cohesion: 0.11
Nodes (11): EmailVerificationNotificationController, NewPasswordController, PasswordController, Authenticate, TrustProxies, Illuminate\Auth\Middleware\Authenticate, Illuminate\Cache\RateLimiting\Limit, Illuminate\Contracts\Http\Kernel (+3 more)

### Community 1 - "MetaTag"
Cohesion: 0.14
Nodes (4): DoorController, MainController, FilterRequest, MetaTag

### Community 2 - "User"
Cohesion: 0.06
Nodes (24): User, EventServiceProvider, CreatesApplication, Illuminate\Auth\Events\Registered, Illuminate\Auth\Events\Verified, Illuminate\Auth\Listeners\SendEmailVerificationNotification, Illuminate\Auth\Notifications\ResetPassword, Illuminate\Foundation\Auth\User (+16 more)

### Community 3 - "Manufacturer"
Cohesion: 0.06
Nodes (17): CreateManufacturerDTO, DestroyManufacturerDTO, UpdateManufacturerDTO, ManufacturerController, ManufacturerController, CreateManufacturerRequest, Manufacturer, ManufacturerService (+9 more)

### Community 4 - "Illuminate\Database\Eloquent\Builder"
Cohesion: 0.15
Nodes (6): AbstractFilter, apply(), ProductFilter, scopeFilter(), FilterInterface, Illuminate\Database\Eloquent\Builder

### Community 5 - "ApiResponse"
Cohesion: 0.12
Nodes (9): GlobalFilterDTO, ApiResponse, FilterController, FilterV2Request, CatalogFilterV2Service, GlobalFilterService, Exception, Illuminate\Database\QueryException (+1 more)

### Community 6 - "MetaTemplateProduct"
Cohesion: 0.15
Nodes (6): GetMetaTagsProductDTO, UpdateMetaTagsProductDTO, MetaTemplateProduct, MetaTagsProductRepository, MetaTagsProductService, Illuminate\Support\Facades\DB

### Community 7 - "Review"
Cohesion: 0.18
Nodes (5): ReviewController, ReviewController, Review, ReviewService, ReviewSeeder

### Community 8 - "ImageService"
Cohesion: 0.06
Nodes (19): ConvertAviDveriStaticImagesToWebpCommand, GenerateTagPagesCommand, MigrateAllImagesToWebpCommand, MigrateStorageImagesToWebpCommand, ConvertUploadedImageToWebpHelper, save_image(), SlugGenerateHelper, ImageRepository (+11 more)

### Community 9 - "FeedbackMail"
Cohesion: 0.17
Nodes (9): FeedbackMail, Illuminate\Bus\Queueable, Illuminate\Contracts\Queue\ShouldQueue, Illuminate\Mail\Mailable, Illuminate\Mail\Mailables\Content, Illuminate\Mail\Mailables\Envelope, Illuminate\Queue\SerializesModels, Illuminate\Support\Facades\Mail (+1 more)

### Community 10 - "Filter API v2"
Cohesion: 0.09
Nodes (24): mysql (MariaDB 10.3), nginx:latest, php-fpm, redis, web (nginx), ApiResponse, Endpoint, Filter API v2 (+16 more)

### Community 12 - "Product"
Cohesion: 0.11
Nodes (4): AdminController, Search, Product, Livewire\Component

### Community 13 - "Illuminate\Foundation\Http\FormRequest"
Cohesion: 0.19
Nodes (4): DoorRequest, MetaTagRequest, ProfileUpdateRequest, Illuminate\Foundation\Http\FormRequest

### Community 14 - "ProductController"
Cohesion: 0.14
Nodes (4): add_doors_colors(), add_fittings_colors(), ProductController, ProductRequest

### Community 15 - "Graphify — установка и обновление"
Cohesion: 0.11
Nodes (17): 1. Установка CLI (один раз на машине), 2. Подключить к проекту и Cursor, 3. Игнор файлов, 4. Первый билд графа, 5. Как пользоваться, 6. Обновление графа после правок кода, 7. Обновление самого Graphify, 8. Git: что коммитить (+9 more)

### Community 16 - "RouteServiceProvider"
Cohesion: 0.19
Nodes (6): ConfirmablePasswordController, RedirectIfAuthenticated, RouteServiceProvider, Illuminate\Foundation\Support\Providers\RouteServiceProvider, Illuminate\Support\Facades\Auth, Symfony\Component\HttpFoundation\Response

### Community 17 - "Illuminate\Http\RedirectResponse"
Cohesion: 0.17
Nodes (5): AuthenticatedSessionController, MetaTagsProductController, ProfileController, Illuminate\Http\RedirectResponse, Illuminate\Support\Facades\Redirect

### Community 18 - "composer.json"
Cohesion: 0.20
Nodes (9): description, extra, laravel, dont-discover, license, minimum-stability, name, prefer-stable (+1 more)

### Community 19 - "scripts"
Cohesion: 0.20
Nodes (10): scripts, post-autoload-dump, post-create-project-cmd, post-root-package-install, post-update-cmd, Illuminate\\Foundation\\ComposerScripts::postAutoloadDump, @php artisan key:generate --ansi, @php artisan package:discover --ansi (+2 more)

### Community 20 - "create_entrance_door.blade.php"
Cohesion: 0.20
Nodes (9): avi-dveri.admin.partials.door_attrs_checkboxes, avi-dveri.admin.partials.entrance_door_material_select, avi-dveri.admin.partials.image_upload_limit_notice, avi-dveri.admin.partials.product_availability_radios, avi-dveri.admin.partials.product_brand_select, avi-dveri.admin.partials.product_label_checkboxes, avi-dveri.admin.partials.product_size_row_actions, avi-dveri.admin.partials.product_tag_checkboxes (+1 more)

### Community 21 - "create_interior_door.blade.php"
Cohesion: 0.20
Nodes (9): avi-dveri.admin.partials.door_attrs_checkboxes, avi-dveri.admin.partials.image_upload_limit_notice, avi-dveri.admin.partials.interior_door_material_select, avi-dveri.admin.partials.product_availability_radios, avi-dveri.admin.partials.product_brand_select, avi-dveri.admin.partials.product_label_checkboxes, avi-dveri.admin.partials.product_size_row_actions, avi-dveri.admin.partials.product_tag_checkboxes (+1 more)

### Community 22 - "edit_entrance_door.blade.php"
Cohesion: 0.20
Nodes (9): avi-dveri.admin.partials.door_attrs_checkboxes, avi-dveri.admin.partials.entrance_door_material_select, avi-dveri.admin.partials.image_upload_limit_notice, avi-dveri.admin.partials.product_availability_radios, avi-dveri.admin.partials.product_brand_select, avi-dveri.admin.partials.product_label_checkboxes, avi-dveri.admin.partials.product_size_row_actions, avi-dveri.admin.partials.product_tag_checkboxes (+1 more)

### Community 23 - "edit_interior_door.blade.php"
Cohesion: 0.20
Nodes (9): avi-dveri.admin.partials.door_attrs_checkboxes, avi-dveri.admin.partials.image_upload_limit_notice, avi-dveri.admin.partials.interior_door_material_select, avi-dveri.admin.partials.product_availability_radios, avi-dveri.admin.partials.product_brand_select, avi-dveri.admin.partials.product_label_checkboxes, avi-dveri.admin.partials.product_size_row_actions, avi-dveri.admin.partials.product_tag_checkboxes (+1 more)

### Community 24 - "Illuminate\View\View"
Cohesion: 0.23
Nodes (4): EmailVerificationPromptController, MetaTagsPageController, AdminMetaPages, Illuminate\View\View

### Community 26 - "Illuminate\Support\ServiceProvider"
Cohesion: 0.20
Nodes (5): AppServiceProvider, BroadcastServiceProvider, Illuminate\Support\Facades\Broadcast, Illuminate\Support\Facades\Facade, Illuminate\Support\ServiceProvider

### Community 27 - "files"
Cohesion: 0.22
Nodes (9): autoload, files, psr-4, App\\, Database\\Factories\\, Database\\Seeders\\, app/Helpers/add_doors_colors.php, app/Helpers/add_fittings_colors.php (+1 more)

### Community 28 - "require"
Cohesion: 0.22
Nodes (9): require, guzzlehttp/guzzle, intervention/image, laravel/breeze, laravel/framework, laravel/sanctum, laravel/tinker, livewire/livewire (+1 more)

### Community 29 - "require-dev"
Cohesion: 0.22
Nodes (9): require-dev, barryvdh/laravel-debugbar, fakerphp/faker, laravel/pint, laravel/sail, mockery/mockery, nunomaduro/collision, phpunit/phpunit (+1 more)

### Community 31 - "2026_03_14_110247_add_slug_to_products_table.php"
Cohesion: 0.70
Nodes (4): down(), hasUniqueSlugIndex(), slugColumnIsNullable(), up()

### Community 32 - "RegisteredUserController.php"
Cohesion: 0.25
Nodes (4): RegisteredUserController, Illuminate\Auth\Events\PasswordReset, Illuminate\Support\Facades\Hash, Illuminate\Validation\Rules

### Community 33 - "CatalogFilterV2Service.php"
Cohesion: 0.18
Nodes (3): CatalogProductDTO, ProductUrlHelper, Illuminate\Contracts\Pagination\LengthAwarePaginator

### Community 34 - "Illuminate\Support\Str"
Cohesion: 0.24
Nodes (4): UserFactory, Illuminate\Database\Eloquent\Factories\Factory, Illuminate\Support\Str, static

### Community 35 - "Controller"
Cohesion: 0.16
Nodes (8): LoginController, RegisterController, MailController, TagPageController, Controller, Illuminate\Foundation\Auth\Access\AuthorizesRequests, Illuminate\Foundation\Validation\ValidatesRequests, Illuminate\Routing\Controller

### Community 36 - "config"
Cohesion: 0.29
Nodes (7): pestphp/pest-plugin, php-http/discovery, config, allow-plugins, optimize-autoloader, preferred-install, sort-packages

### Community 37 - "product_page.blade.php"
Cohesion: 0.29
Nodes (6): includes.avi-dveri.product_breadcrumbs, includes.avi-dveri.product_category, includes.avi-dveri.product_card_details, includes.avi-dveri.product_card_images, includes.avi-dveri.product_card_labels, includes.avi-dveri.product_route

### Community 38 - "create_fitting.blade.php"
Cohesion: 0.29
Nodes (6): avi-dveri.admin.partials.image_upload_limit_notice, avi-dveri.admin.partials.product_availability_radios, avi-dveri.admin.partials.product_brand_select, avi-dveri.admin.partials.product_label_checkboxes, avi-dveri.admin.partials.product_tag_checkboxes, avi-dveri.admin.partials.slug_autofill

### Community 39 - "edit_fitting.blade.php"
Cohesion: 0.29
Nodes (6): avi-dveri.admin.partials.image_upload_limit_notice, avi-dveri.admin.partials.product_availability_radios, avi-dveri.admin.partials.product_brand_select, avi-dveri.admin.partials.product_label_checkboxes, avi-dveri.admin.partials.product_tag_checkboxes, avi-dveri.admin.partials.slug_autofill

### Community 40 - "Kernel"
Cohesion: 0.40
Nodes (3): Kernel, Illuminate\Console\Scheduling\Schedule, Illuminate\Foundation\Console\Kernel

### Community 41 - "Handler"
Cohesion: 0.33
Nodes (4): Handler, Illuminate\Foundation\Exceptions\Handler, Symfony\Component\HttpKernel\Exception\NotFoundHttpException, Throwable

### Community 42 - "avi-dveri/index.blade.php"
Cohesion: 0.33
Nodes (5): includes.avi-dveri.home_benefits, includes.avi-dveri.product_card_details, includes.avi-dveri.product_card_images, includes.avi-dveri.product_card_labels, includes.avi-dveri.product_route

### Community 43 - "apartment_doors.blade.php"
Cohesion: 0.33
Nodes (5): includes.avi-dveri.aside_catalog, includes.avi-dveri.aside_filter, includes.avi-dveri.catalog_tags, includes.avi-dveri.faq, includes.avi-dveri.products

### Community 44 - "entrance_doors/entrance_doors.blade.php"
Cohesion: 0.33
Nodes (5): includes.avi-dveri.aside_catalog, includes.avi-dveri.aside_filter, includes.avi-dveri.catalog_tags, includes.avi-dveri.faq, includes.avi-dveri.products

### Community 45 - "street_doors.blade.php"
Cohesion: 0.33
Nodes (5): includes.avi-dveri.aside_catalog, includes.avi-dveri.aside_filter, includes.avi-dveri.catalog_tags, includes.avi-dveri.faq, includes.avi-dveri.products

### Community 46 - "thermal_break_doors.blade.php"
Cohesion: 0.33
Nodes (5): includes.avi-dveri.aside_catalog, includes.avi-dveri.aside_filter, includes.avi-dveri.catalog_tags, includes.avi-dveri.faq, includes.avi-dveri.products

### Community 47 - "eco_veneer_doors.blade.php"
Cohesion: 0.33
Nodes (5): includes.avi-dveri.aside_catalog, includes.avi-dveri.aside_filter, includes.avi-dveri.catalog_tags, includes.avi-dveri.faq, includes.avi-dveri.products

### Community 48 - "enamel_doors.blade.php"
Cohesion: 0.33
Nodes (5): includes.avi-dveri.aside_catalog, includes.avi-dveri.aside_filter, includes.avi-dveri.catalog_tags, includes.avi-dveri.faq, includes.avi-dveri.products

### Community 49 - "hidden_doors.blade.php"
Cohesion: 0.33
Nodes (5): includes.avi-dveri.aside_catalog, includes.avi-dveri.aside_filter, includes.avi-dveri.catalog_tags, includes.avi-dveri.faq, includes.avi-dveri.products

### Community 50 - "interior_doors/interior_doors.blade.php"
Cohesion: 0.33
Nodes (5): includes.avi-dveri.aside_catalog, includes.avi-dveri.aside_filter, includes.avi-dveri.catalog_tags, includes.avi-dveri.faq, includes.avi-dveri.products

### Community 51 - "solid_doors.blade.php"
Cohesion: 0.33
Nodes (5): includes.avi-dveri.aside_catalog, includes.avi-dveri.aside_filter, includes.avi-dveri.catalog_tags, includes.avi-dveri.faq, includes.avi-dveri.products

### Community 52 - "avi-dveri/fittings/fittings.blade.php"
Cohesion: 0.33
Nodes (5): includes.avi-dveri.aside_catalog, includes.avi-dveri.aside_filter, includes.avi-dveri.catalog_tags, includes.avi-dveri.faq, includes.avi-dveri.products

### Community 53 - "Illuminate\Database\Eloquent\Model"
Cohesion: 0.21
Nodes (5): Image, Illuminate\Database\Eloquent\Factories\HasFactory, Illuminate\Database\Eloquent\Model, Illuminate\Database\Eloquent\Relations\BelongsToMany, Illuminate\Database\Eloquent\Relations\MorphTo

### Community 55 - "eximer_doors.blade.php"
Cohesion: 0.40
Nodes (4): includes.avi-dveri.aside_catalog, includes.avi-dveri.aside_filter, includes.avi-dveri.catalog_tags, includes.avi-dveri.products

### Community 56 - "flex_enamel_doors.blade.php"
Cohesion: 0.40
Nodes (4): includes.avi-dveri.aside_catalog, includes.avi-dveri.aside_filter, includes.avi-dveri.catalog_tags, includes.avi-dveri.products

### Community 57 - "mdf_doors.blade.php"
Cohesion: 0.40
Nodes (4): includes.avi-dveri.aside_catalog, includes.avi-dveri.aside_filter, includes.avi-dveri.catalog_tags, includes.avi-dveri.products

### Community 58 - "mdf_hdf_doors.blade.php"
Cohesion: 0.40
Nodes (4): includes.avi-dveri.aside_catalog, includes.avi-dveri.aside_filter, includes.avi-dveri.catalog_tags, includes.avi-dveri.products

### Community 59 - "polypropylene_doors.blade.php"
Cohesion: 0.40
Nodes (4): includes.avi-dveri.aside_catalog, includes.avi-dveri.aside_filter, includes.avi-dveri.catalog_tags, includes.avi-dveri.products

### Community 60 - "solid_mdf_doors.blade.php"
Cohesion: 0.40
Nodes (4): includes.avi-dveri.aside_catalog, includes.avi-dveri.aside_filter, includes.avi-dveri.catalog_tags, includes.avi-dveri.products

### Community 61 - "economy_fittings.blade.php"
Cohesion: 0.40
Nodes (4): includes.avi-dveri.aside_catalog, includes.avi-dveri.aside_filter, includes.avi-dveri.catalog_tags, includes.avi-dveri.products

### Community 62 - "premium_fittings.blade.php"
Cohesion: 0.40
Nodes (4): includes.avi-dveri.aside_catalog, includes.avi-dveri.aside_filter, includes.avi-dveri.catalog_tags, includes.avi-dveri.products

### Community 63 - "standard_fittings.blade.php"
Cohesion: 0.40
Nodes (4): includes.avi-dveri.aside_catalog, includes.avi-dveri.aside_filter, includes.avi-dveri.catalog_tags, includes.avi-dveri.products

### Community 64 - "avi-dveri/products.blade.php"
Cohesion: 0.40
Nodes (4): includes.avi-dveri.product_card_details, includes.avi-dveri.product_card_images, includes.avi-dveri.product_card_labels, includes.avi-dveri.product_route

### Community 66 - "DoorController.php"
Cohesion: 0.19
Nodes (5): FilterDTO, FittingController, ManufacturerRepository, FilterService, Illuminate\Support\Facades\URL

### Community 67 - "README.md"
Cohesion: 0.22
Nodes (8): About Laravel, Code of Conduct, Contributing, Laravel Sponsors, Learning Laravel, License, Premium Partners, Security Vulnerabilities

### Community 71 - "profile/edit.blade.php"
Cohesion: 0.50
Nodes (3): profile.partials.delete-user-form, profile.partials.update-password-form, profile.partials.update-profile-information-form

### Community 72 - "manufacturers/create.blade.php"
Cohesion: 0.50
Nodes (3): avi-dveri.admin.manufacturers._alerts, avi-dveri.admin.manufacturers._tabs, avi-dveri.admin.partials.slug_autofill

### Community 73 - "manufacturers/edit.blade.php"
Cohesion: 0.50
Nodes (3): avi-dveri.admin.manufacturers._alerts, avi-dveri.admin.manufacturers._tabs, avi-dveri.admin.partials.slug_autofill

### Community 74 - "index_door.blade.php"
Cohesion: 0.50
Nodes (3): avi-dveri.admin.manufacturers._alerts, avi-dveri.admin.manufacturers._table, avi-dveri.admin.manufacturers._tabs

### Community 75 - "index_fitting.blade.php"
Cohesion: 0.50
Nodes (3): avi-dveri.admin.manufacturers._alerts, avi-dveri.admin.manufacturers._table, avi-dveri.admin.manufacturers._tabs

### Community 76 - "index_general.blade.php"
Cohesion: 0.50
Nodes (3): avi-dveri.admin.manufacturers._alerts, avi-dveri.admin.manufacturers._table, avi-dveri.admin.manufacturers._tabs

### Community 85 - "autoload-dev"
Cohesion: 0.67
Nodes (3): autoload-dev, psr-4, Tests\\

### Community 86 - "keywords"
Cohesion: 0.67
Nodes (3): keywords, framework, laravel

### Community 90 - "LoginRequest"
Cohesion: 0.27
Nodes (4): LoginRequest, Illuminate\Auth\Events\Lockout, Illuminate\Support\Facades\RateLimiter, Illuminate\Validation\ValidationException

### Community 103 - "ProductService"
Cohesion: 0.16
Nodes (6): CreateProductDTO, UpdateProductDTO, PromotionsController, ProductRepository, ProductService, Illuminate\Pagination\LengthAwarePaginator

### Community 108 - "MailRequest"
Cohesion: 0.17
Nodes (3): MailRequest, ReviewRequest, Illuminate\Support\Facades\Http

### Community 110 - "CreatesApplication.php"
Cohesion: 0.67
Nodes (3): Illuminate\Contracts\Console\Kernel, Illuminate\Foundation\Application, createApplication()

### Community 143 - "logging.php"
Cohesion: 0.40
Nodes (4): Monolog\Handler\NullHandler, Monolog\Handler\StreamHandler, Monolog\Handler\SyslogUdpHandler, Monolog\Processor\PsrLogMessageProcessor

## Knowledge Gaps
- **290 isolated node(s):** `name`, `type`, `description`, `laravel`, `framework` (+285 more)
  These have ≤1 connection - possible missing edges or undocumented components.
- **77 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `Product` connect `Product` to `CatalogFilterV2Service.php`, `MetaTag`, `ApiResponse`, `MetaTemplateProduct`, `ProductService`, `Review`, `SitemapController.php`, `ImageService`, `2026_03_10_120000_add_slug_to_products_table.php`, `ProductController`, `Illuminate\Database\Eloquent\Model`, `TagPageRepository`, `2026_03_14_110247_add_slug_to_products_table.php`?**
  _High betweenness centrality (0.094) - this node is a cross-community bridge._
- **Why does `Controller` connect `Controller` to `RegisteredUserController.php`, `Illuminate\Http\Request`, `DoorController.php`, `PasswordResetLinkController.php`, `Manufacturer`, `MetaTag`, `ApiResponse`, `ProductService`, `Review`, `FeedbackMail`, `VerifyEmailController.php`, `SitemapController.php`, `Product`, `ProductController`, `RouteServiceProvider`, `Illuminate\Http\RedirectResponse`, `Tag`, `Illuminate\View\View`?**
  _High betweenness centrality (0.083) - this node is a cross-community bridge._
- **Why does `User` connect `User` to `RegisteredUserController.php`, `Controller`, `UserRequest`, `Illuminate\Foundation\Http\FormRequest`, `Illuminate\Database\Eloquent\Model`?**
  _High betweenness centrality (0.041) - this node is a cross-community bridge._
- **What connects `name`, `type`, `description` to the rest of the system?**
  _290 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `Illuminate\Http\Request` be split into smaller, more focused modules?**
  _Cohesion score 0.11462450592885376 - nodes in this community are weakly interconnected._
- **Should `MetaTag` be split into smaller, more focused modules?**
  _Cohesion score 0.14482758620689656 - nodes in this community are weakly interconnected._
- **Should `User` be split into smaller, more focused modules?**
  _Cohesion score 0.058469945355191254 - nodes in this community are weakly interconnected._