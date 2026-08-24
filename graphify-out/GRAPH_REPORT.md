# Graph Report - Avi-dveri_full  (2026-08-24)

## Corpus Check
- 361 files · ~65,744 words
- Verdict: corpus is large enough that graph structure adds value.

## Summary
- 1328 nodes · 1989 edges · 266 communities (188 shown, 78 thin omitted)
- Extraction: 99% EXTRACTED · 1% INFERRED · 0% AMBIGUOUS · INFERRED: 12 edges (avg confidence: 0.8)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `b6325c86`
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
- DoorRequest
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
- MetaTagsPageController.php
- TagController.php
- Illuminate\Support\ServiceProvider
- files
- require
- require-dev
- TagPageRepository
- 2026_03_14_110247_add_slug_to_products_table.php
- routes/auth.php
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
- CreateManufacturerRequest
- Illuminate\Foundation\Http\FormRequest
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
- ProfileController.php
- README.md
- Illuminate\View\View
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
- Illuminate\Database\Schema\Blueprint
- RedirectIfAuthenticated.php
- LoginRequest
- Illuminate\Support\Facades\Schema
- Illuminate\Database\Migrations\Migration
- NewPasswordController.php
- .edit
- StoreReviewRequest
- FittingRequest
- ProductController.php
- MetaTagRequest
- MailController.php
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
- TagPages
- AdminController
- SitemapController.php
- ImageRequest
- Search.php

## God Nodes (most connected - your core abstractions)
1. `Product` - 63 edges
2. `Controller` - 57 edges
3. `MetaTag` - 39 edges
4. `User` - 35 edges
5. `Tag` - 30 edges
6. `ProductService` - 29 edges
7. `Manufacturer` - 26 edges
8. `FilterRequest` - 25 edges
9. `DoorController` - 24 edges
10. `ProductRepository` - 24 edges

## Surprising Connections (you probably didn't know these)
- `Catalog query param disallows` --semantically_similar_to--> `Filter API v2`  [INFERRED] [semantically similar]
  public/robots.txt → docs/filter-api-v2.md
- `Laravel paginator` --conceptually_related_to--> `Laravel`  [INFERRED]
  docs/filter-api-v2.md → README.md
- `up()` --calls--> `Product`  [EXTRACTED]
  database/migrations/2026_03_10_120000_add_slug_to_products_table.php → app/Models/Product.php
- `up()` --calls--> `Product`  [EXTRACTED]
  database/migrations/2026_03_14_110247_add_slug_to_products_table.php → app/Models/Product.php
- `php-fpm` --conceptually_related_to--> `Laravel`  [INFERRED]
  docker-compose.yml → README.md

## Import Cycles
- None detected.

## Hyperedges (group relationships)
- **Local Docker application stack** — docker_compose_web, docker_compose_php_fpm, docker_compose_mysql, docker_compose_redis [EXTRACTED 1.00]
- **Filter API v2 response composition** — docs_filter_api_v2_filter_api_v2, docs_filter_api_v2_apiresponse, docs_filter_api_v2_laravel_paginator, docs_filter_api_v2_product_dto [EXTRACTED 1.00]

## Communities (266 total, 78 thin omitted)

### Community 0 - "Illuminate\Http\Request"
Cohesion: 0.12
Nodes (11): NewPasswordController, ManufacturerController, Authenticate, TrustProxies, Illuminate\Auth\Middleware\Authenticate, Illuminate\Cache\RateLimiting\Limit, Illuminate\Contracts\Http\Kernel, Illuminate\Http\Middleware\TrustProxies (+3 more)

### Community 1 - "MetaTag"
Cohesion: 0.07
Nodes (13): FilterDTO, DoorController, FittingController, MainController, PromotionsController, FilterRequest, MetaTag, ManufacturerRepository (+5 more)

### Community 2 - "User"
Cohesion: 0.06
Nodes (22): RegisterController, UserRequest, User, CreatesApplication, Illuminate\Auth\Events\Verified, Illuminate\Auth\Notifications\ResetPassword, Illuminate\Foundation\Auth\User, Illuminate\Foundation\Testing\RefreshDatabase (+14 more)

### Community 3 - "Manufacturer"
Cohesion: 0.10
Nodes (10): CreateManufacturerDTO, DestroyManufacturerDTO, UpdateManufacturerDTO, ManufacturerController, UpdateManufacturerRequest, Manufacturer, ManufacturerService, Illuminate\Contracts\Foundation\Application (+2 more)

### Community 4 - "Illuminate\Database\Eloquent\Builder"
Cohesion: 0.08
Nodes (15): AbstractFilter, apply(), ProductFilter, Door, Fitting, scopeFilter(), DoorRepository, FittingRepository (+7 more)

### Community 5 - "ApiResponse"
Cohesion: 0.09
Nodes (11): GlobalFilterDTO, ApiResponse, ReviewController, FilterController, FilterV2Request, ReviewRequest, CatalogFilterV2Service, GlobalFilterService (+3 more)

### Community 6 - "MetaTemplateProduct"
Cohesion: 0.15
Nodes (5): GetMetaTagsProductDTO, UpdateMetaTagsProductDTO, MetaTemplateProduct, MetaTagsProductRepository, MetaTagsProductService

### Community 7 - "Review"
Cohesion: 0.14
Nodes (7): ReviewController, Review, ReviewService, DatabaseSeeder, ReviewSeeder, TagSeeder, Illuminate\Database\Seeder

### Community 8 - "ImageService"
Cohesion: 0.07
Nodes (17): ConvertAviDveriStaticImagesToWebpCommand, GenerateTagPagesCommand, MigrateAllImagesToWebpCommand, MigrateStorageImagesToWebpCommand, ConvertUploadedImageToWebpHelper, save_image(), SlugGenerateHelper, Image (+9 more)

### Community 9 - "FeedbackMail"
Cohesion: 0.22
Nodes (7): FeedbackMail, Illuminate\Bus\Queueable, Illuminate\Contracts\Queue\ShouldQueue, Illuminate\Mail\Mailable, Illuminate\Mail\Mailables\Content, Illuminate\Mail\Mailables\Envelope, Illuminate\Queue\SerializesModels

### Community 10 - "Filter API v2"
Cohesion: 0.09
Nodes (24): mysql (MariaDB 10.3), nginx:latest, php-fpm, redis, web (nginx), ApiResponse, Endpoint, Filter API v2 (+16 more)

### Community 15 - "Graphify — установка и обновление"
Cohesion: 0.11
Nodes (17): 1. Установка CLI (один раз на машине), 2. Подключить к проекту и Cursor, 3. Игнор файлов, 4. Первый билд графа, 5. Как пользоваться, 6. Обновление графа после правок кода, 7. Обновление самого Graphify, 8. Git: что коммитить (+9 more)

### Community 16 - "RouteServiceProvider"
Cohesion: 0.15
Nodes (8): EventServiceProvider, RouteServiceProvider, Illuminate\Auth\Events\Registered, Illuminate\Auth\Listeners\SendEmailVerificationNotification, Illuminate\Foundation\Support\Providers\EventServiceProvider, Illuminate\Foundation\Support\Providers\RouteServiceProvider, Illuminate\Support\Facades\Auth, Illuminate\Validation\Rules

### Community 17 - "Illuminate\Http\RedirectResponse"
Cohesion: 0.18
Nodes (4): AuthenticatedSessionController, MetaTagsProductController, MetaTemplateProductRequest, Illuminate\Http\RedirectResponse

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

### Community 24 - "MetaTagsPageController.php"
Cohesion: 0.18
Nodes (3): MetaTagsPageController, MetaPageRequest, AdminMetaPages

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
Cohesion: 0.36
Nodes (5): down(), hasUniqueSlugIndex(), slugColumnIsNullable(), up(), Illuminate\Support\Facades\DB

### Community 32 - "routes/auth.php"
Cohesion: 0.17
Nodes (4): ConfirmablePasswordController, PasswordController, RegisteredUserController, Illuminate\Validation\Rules\Password

### Community 33 - "CatalogFilterV2Service.php"
Cohesion: 0.18
Nodes (3): CatalogProductDTO, ProductUrlHelper, Illuminate\Contracts\Pagination\LengthAwarePaginator

### Community 34 - "Illuminate\Support\Str"
Cohesion: 0.22
Nodes (5): UserFactory, Illuminate\Database\Eloquent\Factories\Factory, Illuminate\Support\Facades\Hash, Illuminate\Support\Str, static

### Community 35 - "Controller"
Cohesion: 0.16
Nodes (8): EmailVerificationNotificationController, VerifyEmailController, LoginController, Controller, Illuminate\Foundation\Auth\Access\AuthorizesRequests, Illuminate\Foundation\Auth\EmailVerificationRequest, Illuminate\Foundation\Validation\ValidatesRequests, Illuminate\Routing\Controller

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

### Community 66 - "ProfileController.php"
Cohesion: 0.29
Nodes (3): ProfileController, ProfileUpdateRequest, Illuminate\Support\Facades\Redirect

### Community 67 - "README.md"
Cohesion: 0.22
Nodes (8): About Laravel, Code of Conduct, Contributing, Laravel Sponsors, Learning Laravel, License, Premium Partners, Security Vulnerabilities

### Community 68 - "Illuminate\View\View"
Cohesion: 0.26
Nodes (5): EmailVerificationPromptController, AppLayout, GuestLayout, Illuminate\View\Component, Illuminate\View\View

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

### Community 89 - "RedirectIfAuthenticated.php"
Cohesion: 0.31
Nodes (4): RedirectIfAuthenticated, FeedbackForm, Closure, Symfony\Component\HttpFoundation\Response

### Community 90 - "LoginRequest"
Cohesion: 0.31
Nodes (3): LoginRequest, Illuminate\Auth\Events\Lockout, Illuminate\Validation\ValidationException

### Community 99 - "NewPasswordController.php"
Cohesion: 0.29
Nodes (3): PasswordResetLinkController, Illuminate\Auth\Events\PasswordReset, Illuminate\Support\Facades\Password

### Community 108 - "MailController.php"
Cohesion: 0.18
Nodes (5): MailController, MailRequest, Illuminate\Support\Facades\Http, Illuminate\Support\Facades\Mail, Illuminate\Support\Facades\Session

### Community 110 - "CreatesApplication.php"
Cohesion: 0.67
Nodes (3): Illuminate\Contracts\Console\Kernel, Illuminate\Foundation\Application, createApplication()

### Community 143 - "logging.php"
Cohesion: 0.40
Nodes (4): Monolog\Handler\NullHandler, Monolog\Handler\StreamHandler, Monolog\Handler\SyslogUdpHandler, Monolog\Processor\PsrLogMessageProcessor

## Knowledge Gaps
- **290 isolated node(s):** `name`, `type`, `description`, `laravel`, `framework` (+285 more)
  These have ≤1 connection - possible missing edges or undocumented components.
- **78 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `Product` connect `Product` to `CatalogFilterV2Service.php`, `MetaTag`, `Illuminate\Database\Eloquent\Builder`, `.edit`, `AdminController`, `ProductController.php`, `ApiResponse`, `SitemapController.php`, `Search.php`, `ImageService`, `MetaTemplateProduct`, `Review`, `ProductController`, `TagPageRepository`, `2026_03_14_110247_add_slug_to_products_table.php`?**
  _High betweenness centrality (0.092) - this node is a cross-community bridge._
- **Why does `Controller` connect `Controller` to `Illuminate\Http\Request`, `MetaTag`, `User`, `Manufacturer`, `Illuminate\Database\Eloquent\Builder`, `ApiResponse`, `AdminController`, `Review`, `SitemapController.php`, `TagPageService`, `ProductController`, `RouteServiceProvider`, `Illuminate\Http\RedirectResponse`, `MetaTagsPageController.php`, `TagController.php`, `routes/auth.php`, `ProfileController.php`, `Illuminate\View\View`, `Tag`, `NewPasswordController.php`, `ProductController.php`, `MailController.php`?**
  _High betweenness centrality (0.080) - this node is a cross-community bridge._
- **Why does `User` connect `User` to `RouteServiceProvider`, `routes/auth.php`, `Illuminate\Database\Eloquent\Builder`, `Illuminate\Foundation\Http\FormRequest`?**
  _High betweenness centrality (0.041) - this node is a cross-community bridge._
- **What connects `name`, `type`, `description` to the rest of the system?**
  _290 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `Illuminate\Http\Request` be split into smaller, more focused modules?**
  _Cohesion score 0.11904761904761904 - nodes in this community are weakly interconnected._
- **Should `MetaTag` be split into smaller, more focused modules?**
  _Cohesion score 0.0711849957374254 - nodes in this community are weakly interconnected._
- **Should `User` be split into smaller, more focused modules?**
  _Cohesion score 0.05817028027498678 - nodes in this community are weakly interconnected._