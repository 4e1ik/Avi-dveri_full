@extends('layouts.avi-dveri.avi-dveri')

@section('content')
    <h1 class="visually-hidden">Магазин дверей «Ави-Двери»</h1>
    <!-- SLIDER-AREA START  -->
    <section class="slider-area slider-style-2">
        <div class="bend niceties preview-2">
            <div id="ensign-nivoslider" class="slides">
                <img src="{{ asset('/avi-dveri_assets/avi-dveri/img/slider/1.webp') }}" alt=""
                    title="#slider-direction-1" />
                <img src="{{ asset('/avi-dveri_assets/avi-dveri/img/slider/2.webp') }}" alt=""
                    title="#slider-direction-2" />
                <img src="{{ asset('/avi-dveri_assets/avi-dveri/img/slider/3.webp') }}" alt=""
                    title="#slider-direction-3" />
            </div>
            <div id="slider-direction-1" class="t-cn slider-direction">
                <div class="slider-progress"></div>
                <div class="slider-content t-lfl s-tb slider-1">
                    <div class="title-container s-tb-c title-compress">
                        <div class="layer-1">
                            <div class="wow fadeInUpBig" data-wow-duration="2s" data-wow-delay="0.5s">
                                <div class="slider-title3 text-uppercase mb-0"></div>
                            </div>
                            <div class="wow fadeInUpBig" data-wow-duration="2.5s" data-wow-delay="0.5s">
                                <div class="slider-title1 text-uppercase mb-0"><span class="d-md-block">Межкомнатные
                                        двери</span>
                                </div>
                            </div>
                            <div class="wow fadeInUpBig" data-wow-duration="3s" data-wow-delay="0.5s">
                                <div class="slider-title2 text-uppercase">Большой выбор по доступной цене</div>
                            </div>
                            <div class="wow fadeInUpBig" data-wow-duration="3.5s" data-wow-delay="0.5s">
                                <a href="{{ route('interior_doors') }}" class="button-one style-2 text-uppercase mt-20"
                                    data-text="Каталог">Каталог</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- direction 2 -->
            <div id="slider-direction-2" class="slider-direction">
                <div class="slider-progress"></div>
                <div class="slider-content t-lfl s-tb slider-1">
                    <div class="title-container s-tb-c title-compress">
                        <div class="layer-1">
                            <div class="wow fadeInUpBig" data-wow-duration="1s" data-wow-delay="0.5s">
                                <div class="slider-title3 text-uppercase mb-0"></div>
                            </div>
                            <div class="wow fadeInUpBig" data-wow-duration="1.5s" data-wow-delay="0.5s">
                                <div class="slider-title1 text-uppercase"><span class="d-lg-block">Входные двери</span>
                                </div>
                            </div>
                            <div class="wow fadeInUpBig" data-wow-duration="3s" data-wow-delay="0.5s">
                                <div class="slider-title2 text-uppercase">- Улица</div>
                            </div>
                            <div class="wow fadeInUpBig" data-wow-duration="3s" data-wow-delay="0.5s">
                                <div class="slider-title2 text-uppercase">- Квартира</div>
                            </div>
                            <div class="wow fadeInUpBig" data-wow-duration="3s" data-wow-delay="0.5s">
                                <div class="slider-title2 text-uppercase">- Дом</div>
                            </div>
                            <div class="wow fadeInUpBig" data-wow-duration="3.5s" data-wow-delay="0.5s">
                                <a href="{{ route('entrance_doors') }}" class="button-one style-2 text-uppercase mt-20"
                                    data-text="Каталог">Каталог</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- direction 3 -->
            <div id="slider-direction-3" class="slider-direction">
                <div class="slider-progress"></div>
                <div class="slider-content t-lfl s-tb slider-1">
                    <div class="title-container s-tb-c title-compress">
                        <div class="layer-1">
                            <div class="wow fadeInUpBig" data-wow-duration="1s" data-wow-delay="0.5s">
                                <div class="slider-title3 text-uppercase mb-0"></div>
                            </div>
                            <div class="wow fadeInUpBig" data-wow-duration="1.5s" data-wow-delay="0.5s">
                                <div class="slider-title1 text-uppercase mb-0"><span class="d-md-block">Фурнитура</span>
                                </div>
                            </div>
                            <div class="wow fadeInUpBig" data-wow-duration="3s" data-wow-delay="0.5s">
                                <div class="slider-title2 text-uppercase">- Эконом</div>
                            </div>
                            <div class="wow fadeInUpBig" data-wow-duration="3s" data-wow-delay="0.5s">
                                <div class="slider-title2 text-uppercase">- Стандарт</div>
                            </div>
                            <div class="wow fadeInUpBig" data-wow-duration="3s" data-wow-delay="0.5s">
                                <div class="slider-title2 text-uppercase">- Премиум</div>
                            </div>
                            <div class="wow fadeInUpBig" data-wow-duration="3.5s" data-wow-delay="0.5s">
                                <a href="{{ route('fittings') }}" class="button-one style-2 text-uppercase mt-20"
                                    data-text="Каталог">Каталог</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- SLIDER-AREA END -->
    <!-- Categories START -->
    <div class="banner-area pt-80">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <div class="single-banner banner-1 banner-4">
                        <a class="banner-thumb" href="{{ route('entrance_doors') }}">
                            <img src="{{ asset('/avi-dveri_assets/avi-dveri/img/banner/2.webp') }}" alt="" />
                        </a>
                        <div class="background__banner"></div>
                        <div class="banner-brief">
                            <div class="banner-title"><a href="{{ route('entrance_doors') }}">Входные</a></div>
                            <p class="mb-0">двери</p>
                        </div>
                        <div class="banner-button">
                            <a href="{{ route('entrance_doors') }}" class="button-one font-16px"
                                data-text="Перейти">Перейти</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="single-banner banner-1 banner-4">
                        <a class="banner-thumb" href="{{ route('interior_doors') }}">
                            <img src="{{ asset('/avi-dveri_assets/avi-dveri/img/banner/1.webp') }}" alt="" />
                        </a>
                        <div class="background__banner"></div>
                        <div class="banner-brief">
                            <div class="banner-title"><a href="{{ route('interior_doors') }}">Межкомнатные</a></div>
                            <p class="mb-0">двери</p>
                        </div>
                        <div class="banner-button">
                            <a href="{{ route('interior_doors') }}" class="button-one font-16px"
                                data-text="Перейти">Перейти</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="single-banner banner-1 banner-4">
                        <a class="banner-thumb" href="{{ route('fittings') }}">
                            <img src="{{ asset('/avi-dveri_assets/avi-dveri/img/banner/3.webp') }}" alt="" />
                        </a>
                        <div class="background__banner"></div>
                        <div class="banner-brief">
                            <div class="banner-title"><a href="{{ route('fittings') }}">Фурнитура</a></div>
                            <p class="mb-0">двери</p>
                        </div>
                        <div class="banner-button">
                            <a href="{{ route('fittings') }}" class="button-one font-16px"
                                data-text="Перейти">Перейти</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Categories END -->
    @include('includes.avi-dveri.home_benefits')
    <!-- PRODUCT-AREA START -->
    <div class="product-area pt-80 pb-30 product-style-2">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="section-title text-center">
                        <h2 class="title-border">Хит продаж</h2>
                    </div>
                    <div class="product-slider style-2 arrow-left-right">
                        @foreach ($products as $product)
                            <div class="col-12">
                                <div class="single-product">
                                    <div class="product-img">
                                        @include('includes.avi-dveri.product_card_labels', [
                                            'product' => $product,
                                        ])
                                        @include('includes.avi-dveri.product_card_images', [
                                            'product' => $product,
                                        ])
                                    </div>
                                    <div class="product-info clearfix text-center">
                                        <div class="fix">
                                            <div class="post-title"><a
                                                    @include('includes.avi-dveri.product_route')>{{ $product->title }}</a>
                                            </div>
                                            <span class="pro-price-2">
                                                {{ $product->price }} {{ $product->currency }}
                                            </span>
                                            @include('includes.avi-dveri.product_rating_stars', ['product' => $product, 'centered' => true])
                                        </div>
                                        <div class="product-action clearfix">
                                            <button class="button-one submit-btn-4 open_popup_application" type="submit"
                                                data-text="Оставить заявку" data-title="{{ $product->title }}">
                                                Оставить заявку
                                            </button>
                                        </div>
                                        <div class="product-details">
                                            @include('includes.avi-dveri.product_card_details', [
                                                'product' => $product,
                                            ])
                                        </div>
                                    </div>
                                </div>
                                <x-feedback-form :title="$product->title" />
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- PRODUCT-AREA END -->

    <!-- ===== СЕКЦИЯ "О НАС" ===== -->
    <section class="about__section">
        <div class="container">
            <div class="row">
                <div class="section-title text-center">
                    <h2 class="title-border">О компании</h2>
                </div>
                <p class="about-page__text">Компания АВИ-двери основана в 2004 году и за годы работы зарекомендовала себя
                    как надежный поставщик качественных дверей и фурнитуры. Мы предлагаем широкий ассортимент межкомнатных и
                    входных дверей, а также фурнитуры различных ценовых сегментов.</p>
                <p class="about-page__text">Наши преимущества — это индивидуальный подход к каждому клиенту,
                    профессиональные консультации, помощь в выборе и возможность установки «под ключ».</p>
            </div>
        </div>
    </section>

    {{-- ===== СЕКЦИЯ "ПРИМЕРЫ РАБОТ" (заготовка — ждём фото) =====
    <section class="about-page__section">
        <div class="container">
            <div class="section-title text-center">
                <h2 class="title-border">Примеры работ</h2>
            </div>
            <div class="about-page__gallery about-page__gallery--works" id="worksHomeGallery">
                <div class="about-page__gallery-track" id="worksHomeTrack">
                    @php
                        $worksHome = [
                            ['src' => '/avi-dveri_assets/avi-dveri/img/works/1.webp', 'alt' => 'Пример работы 1'],
                            ['src' => '/avi-dveri_assets/avi-dveri/img/works/2.webp', 'alt' => 'Пример работы 2'],
                            ['src' => '/avi-dveri_assets/avi-dveri/img/works/3.webp', 'alt' => 'Пример работы 3'],
                            ['src' => '/avi-dveri_assets/avi-dveri/img/works/4.webp', 'alt' => 'Пример работы 4'],
                            ['src' => '/avi-dveri_assets/avi-dveri/img/works/5.webp', 'alt' => 'Пример работы 5'],
                            ['src' => '/avi-dveri_assets/avi-dveri/img/works/6.webp', 'alt' => 'Пример работы 6'],
                        ];
                    @endphp
                    @foreach ($worksHome as $work)
                        <div class="about-page__gallery-item">
                            <div class="about-page__gallery-card">
                                <div class="about-page__gallery-image">
                                    <span class="about-page__gallery-placeholder">{{ $work['alt'] }}</span>
                                    <div class="about-page__gallery-overlay">
                                        <span class="about-page__gallery-label">Посмотреть</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <button class="about-page__gallery-btn about-page__gallery-btn--prev" id="workHomePrev">‹</button>
                <button class="about-page__gallery-btn about-page__gallery-btn--next" id="workHomeNext">›</button>
            </div>
        </div>
    </section>
    ===== /ПРИМЕРЫ РАБОТ ===== --}}
@endsection

{{-- @push('scripts')
    <script src="{{ asset('/avi-dveri_assets/avi-dveri/js/about-page.js') }}" defer></script>
@endpush --}}
