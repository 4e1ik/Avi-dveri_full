# Graph Report - Avi-dveri_full  (2026-08-25)

## Corpus Check
- 364 files · ~66,448 words
- Verdict: corpus is large enough that graph structure adds value.

## Summary
- 1342 nodes · 2013 edges · 264 communities (183 shown, 81 thin omitted)
- Extraction: 99% EXTRACTED · 1% INFERRED · 0% AMBIGUOUS · INFERRED: 13 edges (avg confidence: 0.8)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `e5fbbd30`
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
- ProductSchemaService
- ImageService
- FeedbackMail
- Filter API v2
- .edit
- Product
- Illuminate\Foundation\Http\FormRequest
- ProductController
- Graphify — установка и обновление
- DoorRequest
- Illuminate\Http\RedirectResponse
- composer.json
- scripts
- create_entrance_door.blade.php
- create_interior_door.blade.php
- edit_entrance_door.blade.php
- edit_interior_door.blade.php
- AdminMetaPages
- StoreTagRequest
- Illuminate\Support\ServiceProvider
- files
- require
- require-dev
- MetaTagRequest
- 2026_03_14_110247_add_slug_to_products_table.php
- Search.php
- ProductUrlHelper
- LoginRequest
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
- Review
- FilterV2Request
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
- Illuminate\View\View
- ValidateSignature
- VerifyCsrfToken
- autoload-dev
- keywords
- Illuminate\Database\Migrations\Migration
- Illuminate\Database\Schema\Blueprint
- MetaPageRequest
- MetaTemplateProductRequest
- Illuminate\Support\Facades\Schema
- UpdateTagRequest
- PasswordResetLinkController.php
- StoreReviewRequest
- FittingRequest
- ProductController.php
- RouteServiceProvider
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
1. `Product` - 71 edges
2. `Controller` - 57 edges
3. `MetaTag` - 37 edges
4. `User` - 35 edges
5. `Tag` - 31 edges
6. `AdminProductService` - 29 edges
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

## Communities (264 total, 81 thin omitted)

### Community 0 - "Illuminate\Http\Request"
Cohesion: 0.11
Nodes (12): NewPasswordController, PasswordController, Authenticate, RedirectIfAuthenticated, TrustProxies, Illuminate\Auth\Events\PasswordReset, Illuminate\Auth\Middleware\Authenticate, Illuminate\Contracts\Http\Kernel (+4 more)

### Community 1 - "MetaTag"
Cohesion: 0.05
Nodes (16): FilterDTO, DoorController, FittingController, MainController, PromotionsController, FilterRequest, MetaTag, ProductRepository (+8 more)

### Community 2 - "User"
Cohesion: 0.06
Nodes (24): User, EventServiceProvider, CreatesApplication, Illuminate\Auth\Events\Registered, Illuminate\Auth\Events\Verified, Illuminate\Auth\Listeners\SendEmailVerificationNotification, Illuminate\Auth\Notifications\ResetPassword, Illuminate\Foundation\Auth\User (+16 more)

### Community 3 - "Manufacturer"
Cohesion: 0.08
Nodes (11): CreateManufacturerDTO, DestroyManufacturerDTO, UpdateManufacturerDTO, ManufacturerController, CreateManufacturerRequest, UpdateManufacturerRequest, Manufacturer, ManufacturerRepository (+3 more)

### Community 4 - "Illuminate\Database\Eloquent\Builder"
Cohesion: 0.07
Nodes (15): AbstractFilter, apply(), ProductFilter, Door, Fitting, scopeFilter(), DoorRepository, FittingRepository (+7 more)

### Community 5 - "ApiResponse"
Cohesion: 0.09
Nodes (12): GlobalFilterDTO, ApiResponse, ManufacturerController, ReviewController, FilterController, ReviewRequest, CatalogFilterV2Service, GlobalFilterService (+4 more)

### Community 6 - "MetaTemplateProduct"
Cohesion: 0.16
Nodes (6): GetMetaTagsProductDTO, UpdateMetaTagsProductDTO, MetaTemplateProduct, MetaTagsProductRepository, MetaTagsProductService, Illuminate\Support\Facades\DB

### Community 8 - "ImageService"
Cohesion: 0.09
Nodes (15): ConvertAviDveriStaticImagesToWebpCommand, MigrateAllImagesToWebpCommand, MigrateStorageImagesToWebpCommand, ConvertUploadedImageToWebpHelper, save_image(), Image, ImageRepository, ImageService (+7 more)

### Community 9 - "FeedbackMail"
Cohesion: 0.17
Nodes (9): FeedbackMail, Illuminate\Bus\Queueable, Illuminate\Contracts\Queue\ShouldQueue, Illuminate\Mail\Mailable, Illuminate\Mail\Mailables\Content, Illuminate\Mail\Mailables\Envelope, Illuminate\Queue\SerializesModels, Illuminate\Support\Facades\Mail (+1 more)

### Community 10 - "Filter API v2"
Cohesion: 0.09
Nodes (24): mysql (MariaDB 10.3), nginx:latest, php-fpm, redis, web (nginx), ApiResponse, Endpoint, Filter API v2 (+16 more)

### Community 13 - "Illuminate\Foundation\Http\FormRequest"
Cohesion: 0.32
Nodes (3): ProfileUpdateRequest, Illuminate\Foundation\Http\FormRequest, Illuminate\Support\Facades\Http

### Community 15 - "Graphify — установка и обновление"
Cohesion: 0.11
Nodes (17): 1. Установка CLI (один раз на машине), 2. Подключить к проекту и Cursor, 3. Игнор файлов, 4. Первый билд графа, 5. Как пользоваться, 6. Обновление графа после правок кода, 7. Обновление самого Graphify, 8. Git: что коммитить (+9 more)

### Community 17 - "Illuminate\Http\RedirectResponse"
Cohesion: 0.15
Nodes (5): AuthenticatedSessionController, EmailVerificationNotificationController, ProfileController, Illuminate\Http\RedirectResponse, Illuminate\Support\Facades\Redirect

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

### Community 33 - "ProductUrlHelper"
Cohesion: 0.15
Nodes (3): CatalogProductDTO, ProductUrlHelper, Illuminate\Contracts\Pagination\LengthAwarePaginator

### Community 34 - "LoginRequest"
Cohesion: 0.13
Nodes (8): LoginRequest, UserFactory, Illuminate\Auth\Events\Lockout, Illuminate\Database\Eloquent\Factories\Factory, Illuminate\Support\Facades\RateLimiter, Illuminate\Support\Str, Illuminate\Validation\ValidationException, static

### Community 35 - "Controller"
Cohesion: 0.15
Nodes (8): ConfirmablePasswordController, LoginController, RegisterController, Controller, Illuminate\Foundation\Auth\Access\AuthorizesRequests, Illuminate\Foundation\Validation\ValidatesRequests, Illuminate\Routing\Controller, Illuminate\Support\Facades\Auth

### Community 36 - "config"
Cohesion: 0.29
Nodes (7): pestphp/pest-plugin, php-http/discovery, config, allow-plugins, optimize-autoloader, preferred-install, sort-packages

### Community 37 - "product_page.blade.php"
Cohesion: 0.25
Nodes (7): includes.avi-dveri.product_breadcrumbs, includes.avi-dveri.product_category, includes.avi-dveri.product_card_details, includes.avi-dveri.product_card_images, includes.avi-dveri.product_card_labels, includes.avi-dveri.product_rating_stars, includes.avi-dveri.product_route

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
Cohesion: 0.29
Nodes (6): includes.avi-dveri.home_benefits, includes.avi-dveri.product_card_details, includes.avi-dveri.product_card_images, includes.avi-dveri.product_card_labels, includes.avi-dveri.product_rating_stars, includes.avi-dveri.product_route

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

### Community 53 - "Review"
Cohesion: 0.07
Nodes (16): GenerateTagPagesCommand, ToggleFakeReviewsCommand, SlugGenerateHelper, ReviewController, Review, ReviewService, AppLayout, FeedbackForm (+8 more)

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
Cohesion: 0.33
Nodes (5): includes.avi-dveri.product_card_details, includes.avi-dveri.product_card_images, includes.avi-dveri.product_card_labels, includes.avi-dveri.product_rating_stars, includes.avi-dveri.product_route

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

### Community 82 - "Illuminate\View\View"
Cohesion: 0.18
Nodes (6): MetaTagsProductController, TagController, MailController, TagPageController, Tag, Illuminate\View\View

### Community 85 - "autoload-dev"
Cohesion: 0.67
Nodes (3): autoload-dev, psr-4, Tests\\

### Community 86 - "keywords"
Cohesion: 0.67
Nodes (3): keywords, framework, laravel

### Community 106 - "RouteServiceProvider"
Cohesion: 0.13
Nodes (8): EmailVerificationPromptController, RegisteredUserController, VerifyEmailController, RouteServiceProvider, Illuminate\Cache\RateLimiting\Limit, Illuminate\Foundation\Auth\EmailVerificationRequest, Illuminate\Foundation\Support\Providers\RouteServiceProvider, Illuminate\Support\Facades\Route

### Community 110 - "CreatesApplication.php"
Cohesion: 0.67
Nodes (3): Illuminate\Contracts\Console\Kernel, Illuminate\Foundation\Application, createApplication()

### Community 143 - "logging.php"
Cohesion: 0.40
Nodes (4): Monolog\Handler\NullHandler, Monolog\Handler\StreamHandler, Monolog\Handler\SyslogUdpHandler, Monolog\Processor\PsrLogMessageProcessor

## Knowledge Gaps
- **293 isolated node(s):** `name`, `type`, `description`, `laravel`, `framework` (+288 more)
  These have ≤1 connection - possible missing edges or undocumented components.
- **81 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `Product` connect `Product` to `Search.php`, `ProductUrlHelper`, `MetaTag`, `Illuminate\Database\Eloquent\Builder`, `ApiResponse`, `MetaTemplateProduct`, `AdminProductController.php`, `SitemapController.php`, `ImageService`, `ProductSchemaService`, `.edit`, `2026_03_10_120000_add_slug_to_products_table.php`, `AdminProductController`, `Review`, `2026_03_14_110247_add_slug_to_products_table.php`?**
  _High betweenness centrality (0.109) - this node is a cross-community bridge._
- **Why does `Controller` connect `Controller` to `Illuminate\Http\Request`, `MetaTag`, `PasswordResetLinkController.php`, `Illuminate\Database\Eloquent\Builder`, `Manufacturer`, `ApiResponse`, `AdminProductController.php`, `SitemapController.php`, `FeedbackMail`, `RouteServiceProvider`, `Product`, `AdminProductController`, `Illuminate\Http\RedirectResponse`, `Illuminate\View\View`, `Review`, `AdminMetaPages`?**
  _High betweenness centrality (0.079) - this node is a cross-community bridge._
- **Why does `User` connect `User` to `Illuminate\Http\Request`, `Controller`, `UserRequest`, `Illuminate\Database\Eloquent\Builder`, `RouteServiceProvider`, `Illuminate\Foundation\Http\FormRequest`?**
  _High betweenness centrality (0.040) - this node is a cross-community bridge._
- **What connects `name`, `type`, `description` to the rest of the system?**
  _293 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `Illuminate\Http\Request` be split into smaller, more focused modules?**
  _Cohesion score 0.11231884057971014 - nodes in this community are weakly interconnected._
- **Should `MetaTag` be split into smaller, more focused modules?**
  _Cohesion score 0.05005107252298264 - nodes in this community are weakly interconnected._
- **Should `User` be split into smaller, more focused modules?**
  _Cohesion score 0.058469945355191254 - nodes in this community are weakly interconnected._