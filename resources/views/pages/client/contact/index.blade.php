@extends('layouts.default')

@section('title', __('contact.seo.title'))
@section('seo_description', __('contact.seo.description'))

@push('css')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <style>
        .apple-form-box {
            background-color: #ffffff;
            border-radius: 24px;
            padding: 40px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.04);
            border: 1px solid #f0f0f0;
        }

        .apple-form-control {
            background-color: #f5f5f7;
            border: 1px solid transparent;
            border-radius: 12px;
            padding: 16px 20px;
            font-size: 1rem;
            color: #1d1d1f;
            transition: all 0.2s ease;
        }

        .apple-form-control:focus {
            background-color: #fff;
            border-color: var(--brand);
            box-shadow: 0 0 0 4px rgba(29, 79, 177, 0.1);
            outline: none;
        }

        .apple-btn-submit {
            background-color: var(--brand);
            color: #fff;
            border-radius: 980px;
            padding: 16px 30px;
            font-size: 1.05rem;
            font-weight: 600;
            border: none;
            width: 100%;
            transition: all 0.3s ease;
        }

        .apple-btn-submit:hover {
            background-color: var(--brand-dark);
            transform: scale(1.02);
        }

    </style>
@endpush

@section('content')
    <section class="page-header-section section-padding section-bg">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 col-12 mx-auto text-center">
                    <h2 class="mb-3 fw-bold">@lang('contact.header.title')</h2>
                    <p class="text-muted" style="font-size: 1.1rem;">@lang('contact.header.subtitle')</p>
                </div>
            </div>
        </div>
    </section>

    <section class="section-padding">
        <div class="container">
            @include('layouts.section.client.contact_block')
        </div>
    </section>
@endsection
@push('js')
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://npmcdn.com/flatpickr/dist/l10n/vn.js"></script>
    <script src="{{ versionResource('assets/client/js/contact.js') }}" defer></script>
@endpush
