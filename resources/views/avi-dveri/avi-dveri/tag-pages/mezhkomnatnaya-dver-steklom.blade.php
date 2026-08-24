@extends('layouts.avi-dveri.avi-dveri')

@section('content')
    <div class="heading-banner-area overlay-bg">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="heading-banner">
                        <div class="heading-banner-title">
                            <h1>Межкомнатная дверь со стеклом</h1>
                        </div>
                        <div class="breadcumbs pb-15">
                            <ul>
                                <li><a href="{{ route('home') }}">Главная</a></li>
                                <li><a href="{{ route('catalog') }}">Каталог</a></li>
                                <li>Межкомнатная дверь со стеклом</li>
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
