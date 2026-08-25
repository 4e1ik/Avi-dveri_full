<div id="products" class="row">
    <!-- Single-product start -->
    @foreach ($products as $product)
        <div data-price="{{ $product->price }}" class="product col-lg-4 col-md-6">
            <div class="single-product">
                <div class="product-img">
                    @include('includes.avi-dveri.product_card_labels', ['product' => $product])
                    @include('includes.avi-dveri.product_card_images', ['product' => $product])
                </div>
                <div class="product-info clearfix text-center">
                    <div class="fix">
                        <div class="post-title">
                            <a @include('includes.avi-dveri.product_route')>{{ $product->title }}</a>
                        </div>
                        <span class="pro-price-2">от {{ $product->price }} {{ $product->currency }}</span>
                        @include('includes.avi-dveri.product_rating_stars', ['product' => $product, 'centered' => true])
                    </div>

                    <!-- ===== КНОПКА "ОСТАВИТЬ ЗАЯВКУ" ===== -->
                    <div class="product-action clearfix">
                        <button class="button-one submit-btn-4 open_popup_application" type="button"
                            data-text="Оставить заявку" data-title="{{ $product->title }}">
                            Оставить заявку
                        </button>
                    </div>
                    <!-- ===================================== -->

                </div>
                <div class="product-details">
                    @include('includes.avi-dveri.product_card_details', ['product' => $product])
                </div>
            </div>
        </div>
    @endforeach
    <!-- Single-product end -->
</div>