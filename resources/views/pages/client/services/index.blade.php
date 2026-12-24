@extends('layouts.default')

@section('title', __('services.seo.title'))
@section('seo_description', __('services.seo.description'))

@push('css')
    <style>
    /* 2. CSS CHO KHỐI CTA ĐÁY TRANG */
    .apple-cta-box {
        background-color: #ffffff;
        border-radius: 28px;
        padding: 60px 40px;
        box-shadow: 0 20px 40px rgba(0,0,0,0.04);
        border: 1px solid rgba(0,0,0,0.03);
    }

    </style>
@endpush

@section('content')
    <section class="page-header-section section-padding section-bg">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 col-12 mx-auto text-center">
                    <h2 class="mb-3 fw-bold">@lang('services.header.title')</h2>
                    <p class="text-muted" style="font-size: 1.15rem;">@lang('master_pages.services.intro_desc')</p>
                </div>
            </div>
        </div>
    </section>

    <section class="section-padding" style="background-color: #fbfbfd;">
        <div class="container">
            
            <div class="mb-5">
                @include('layouts.section.client.services_overview')
            </div>

            <div class="row mb-5">
                <div class="col-12 text-center">
                    <p class="text-muted fst-italic" style="font-size: 1.15rem;">
                        @lang('services.note')
                    </p>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-12">
                    <div class="apple-cta-box text-center">
                        <h2 class="mb-3">
                            @lang('services.cta.title')
                        </h2>
                        <p class="text-muted mb-4" style="font-size: 1.1rem;">
                            @lang('services.cta.desc')
                        </p>
                        <a href="{{ route('contact.index') }}" class="brand-btn">
                            @lang('services.cta.button')
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection