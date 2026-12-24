@extends('layouts.default')
@section('title', __('about_us.seo.title'))
@section('seo_description', __('about_us.seo.description'))
@section('content')
    @include('layouts.section.client.about_intro')

    <section class="section-padding section-bg-grey">
        <div class="container">
            <div class="row">

                <div class="col-lg-7 col-md-6 col-12 order-2 order-md-2 order-lg-1 ms-auto">
                    <div class="contact-info-wrap">
                        <h2 class="mb-3">@lang('about_us.philosophy.title')</h2>
                        <div class="contact-info">
                            <p class="d-flex mb-2">
                                @lang('about_us.philosophy.desc')
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5 col-md-6 col-12 order-1 order-md-1 order-lg-2 mb-4 mb-md-0">
                    <img src="{{ asset('assets/client/images/home-pages/the-synergy.webp') }}"
                        class="custom-text-box-image img-fluid" style="object-fit: contain;" alt="">
                </div>

            </div>
        </div>
    </section>

    <section class="section-padding section-bg-grey">
        <div class="container">
            <div class="row">

                <div class="col-lg-5 col-md-5 col-12 mb-4 mb-md-0">
                    <img src="{{ asset('assets/client/images/home-pages/the-blielf.jpg') }}"
                        class="custom-text-box-image img-fluid" alt="">
                </div>

                <div class="col-lg-6 col-md-7 col-12 ms-auto">
                    <div class="contact-info-wrap">
                        <h2 class="mb-3">@lang('about_us.beliefs.title')</h2>

                        <div class="contact-info">
                            <p class="d-flex mb-3">
                                @lang('about_us.beliefs.items.1')
                            </p>
                            <p class="d-flex mb-3">
                                @lang('about_us.beliefs.items.2')
                            </p>
                            <p class="d-flex mb-3">
                                @lang('about_us.beliefs.items.3')
                            </p>
                            <p class="d-flex mb-3">
                                @lang('about_us.beliefs.items.4')
                            </p>
                            <p class="d-flex mb-3">
                                @lang('about_us.beliefs.items.5')
                            </p>
                            <p class="d-flex mb-3">
                                @lang('about_us.beliefs.items.6')
                            </p>
                            <p class="d-flex mb-3">
                                @lang('about_us.beliefs.items.7')
                            </p>
                            <p class="d-flex mb-3">
                                @lang('about_us.beliefs.items.8')
                            </p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
@endsection