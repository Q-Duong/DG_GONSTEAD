@extends('layouts.default')
@section('title', __('master_pages.seo.title'))
@section('seo_description', __('master_pages.seo.description'))
@push('css')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    {{-- <link rel="stylesheet" href="{{ versionResource('assets/css/main.built.css') }}" type="text/css" as="style" /> --}}
    <style>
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
            color: #fff;
            transform: scale(1.02);
        }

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

        .apple-social-card {
            background-color: #f5f5f7;
            border-radius: 24px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            transition: all 0.3s ease;
            padding-bottom: 0;
            border: 1px solid rgba(0, 0, 0, 0.05);
        }

        .apple-social-card:hover {
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.06);
            transform: translateY(-3px);
        }

        .social-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .social-icon {
            width: 45px;
            height: 45px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            color: #fff;
            flex-shrink: 0;
        }

        .fb-icon {
            background-color: #1877F2;
        }

        .tiktok-icon {
            background-color: #000000;
        }

        .btn-social-follow {
            padding: 8px 20px;
            border-radius: 980px;
            font-size: 0.9rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s ease;
            white-space: nowrap;
        }

        .fb-btn {
            background-color: rgba(24, 119, 242, 0.1);
            color: #1877F2;
        }

        .fb-btn:hover {
            background-color: #1877F2;
            color: #fff;
        }

        .tiktok-btn {
            background-color: rgba(0, 0, 0, 0.08);
            color: #000000;
        }

        .tiktok-btn:hover {
            background-color: #000000;
            color: #fff;
        }

        .social-embed-wrapper {
            background-color: #ffffff;
            border-top: 1px solid #e5e5ea;
            flex-grow: 1;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            min-height: 400px;
            width: 100%;
        }

        .social-embed-wrapper iframe {
            display: block;
            margin: 0 auto;
            min-height: 400px !important;
        }

        .tiktok-embed {
            margin: 0 auto !important;
            min-height: 400px !important;
        }
    </style>
@endpush
@section('content')
    @include('layouts.section.client.hero')
    @include('layouts.section.client.about_intro')

    <section class="section-padding section-bg">
        <div class="container">
            <div class="section-head">
                <h2>@lang('master_pages.header.service')</h2>
                <p>@lang('master_pages.services.intro_desc')</p>
            </div>
            @include('layouts.section.client.services_overview')
            <div class="section-more">
                <a href="{{ route('services.index') }}" class="brand-btn brand-btn-outline">@lang('master_pages.button.view_more')</a>
            </div>
        </div>
    </section>

    <section class="section-padding" id="section_4">
        <div class="container">
            <div class="section-head">
                <h2>@lang('master_pages.header.blog')</h2>
            </div>
            @include('layouts.section.client.press_news')
            <div class="section-more">
                <a href="{{ route('blog.index') }}" class="brand-btn brand-btn-outline">@lang('master_pages.button.view_more')</a>
            </div>
        </div>
    </section>

    <section class="section-padding section-bg">
        <div class="container">
            <div class="section-head">
                <h2>@lang('master_pages.testimonials.title')</h2>
                <p>@lang('master_pages.testimonials.subtitle')</p>
            </div>

            <div class="review-row">
                @foreach ($testimonials as $review)
                    <article class="review-card">
                        <button type="button" class="review-photo {{ $review->image_type == 'screenshot' ? 'is-screenshot' : '' }}"
                            data-image="{{ asset('storage/' . $review->image) }}" data-name="{{ $review->name }}"
                            aria-label="@lang('legal.filter.zoom'): {{ $review->name }}">
                            <img src="{{ asset('storage/' . $review->image) }}" alt="{{ $review->name }}" loading="lazy">
                            <span class="review-zoom" aria-hidden="true"><i class="bi bi-zoom-in"></i></span>
                        </button>
                        <div class="review-info">
                            @if (!empty($review->content))
                                <p class="review-quote">"{{ Str::limit($review->content, 110, '...') }}"</p>
                            @endif
                            <div class="review-person">
                                <span class="review-avatar" aria-hidden="true">{{ mb_substr($review->name, 0, 1) }}</span>
                                <span>
                                    <strong>{{ $review->name }}</strong>
                                    @if ($review->condition)
                                        <small>{{ $review->condition }}</small>
                                    @endif
                                </span>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="section-more">
                <a href="{{ route('testimonials.index') }}" class="brand-btn brand-btn-outline">@lang('master_pages.testimonials.button')</a>
            </div>
        </div>
    </section>

    <div class="modal fade" id="reviewModal" tabindex="-1" aria-labelledby="reviewModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="modal-title" id="reviewModalTitle"></h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="@lang('legal.filter.close')"></button>
                </div>
                <div class="modal-body"><img alt=""></div>
            </div>
        </div>
    </div>

    <section class="contact-section section-padding">
        <div class="container">
            <div class="text-center mb-4 mb-lg-5">
                <h2>@lang('master_pages.header.contact')</h2>
            </div>
            @include('layouts.section.client.contact_block')
        </div>
    </section>

    <section class="section-padding" style="background-color: #ffffff;">
        <div class="container">

            <div class="row mb-5">
                <div class="col-12 text-center">
                    <h2>
                        @lang('master_pages.social.title')
                    </h2>
                    <p class="text-muted mt-2" style="font-size: 1.1rem;">
                        @lang('master_pages.social.subtitle')
                    </p>
                </div>
            </div>

            <div class="row justify-content-center gap-lg-4">

                <div class="col-lg-5 col-md-6 col-12 mb-4 d-flex">
                    <div class="apple-social-card w-100">
                        <div class="social-header px-4 pt-4">
                            <div class="d-flex align-items-center gap-3">
                                <div class="social-icon fb-icon"><i class="bi bi-facebook"></i></div>
                                <div>
                                    <h4 class="mb-0 fw-bold fs-5">@lang('master_pages.social.fb_title')</h4>
                                    <span class="text-muted" style="font-size: 0.85rem;">@lang('master_pages.social.fb_desc')</span>
                                </div>
                            </div>
                            <a href="https://www.facebook.com/profile.php?id=61554579022426" target="_blank"
                                class="btn-social-follow fb-btn">
                                @lang('master_pages.social.follow_fb')
                            </a>
                        </div>

                        <div class="social-embed-wrapper mt-4">
                            <iframe
                                src="https://www.facebook.com/plugins/page.php?href=https%3A%2F%2Fwww.facebook.com%2Fprofile.php%3Fid%3D61554579022426&tabs=timeline&width=400&height=400&small_header=false&adapt_container_width=true&hide_cover=false&show_facepile=true&appId"
                                width="100%" height="400"
                                style="border:none;overflow:hidden; width:100%; max-width:400px;" scrolling="no"
                                frameborder="0" allowfullscreen="true"
                                allow="autoplay; clipboard-write; encrypted-media; picture-in-picture; web-share">
                            </iframe>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5 col-md-6 col-12 mb-4 d-flex">
                    <div class="apple-social-card w-100">
                        <div class="social-header px-4 pt-4">
                            <div class="d-flex align-items-center gap-3">
                                <div class="social-icon tiktok-icon"><i class="bi bi-tiktok"></i></div>
                                <div>
                                    <h4 class="mb-0 fw-bold fs-5">@lang('master_pages.social.tiktok_title')</h4>
                                    <span class="text-muted" style="font-size: 0.85rem;">@lang('master_pages.social.tiktok_desc')</span>
                                </div>
                            </div>
                            <a href="https://www.tiktok.com/@dunggonstead" target="_blank"
                                class="btn-social-follow tiktok-btn">
                                @lang('master_pages.social.follow_tiktok')
                            </a>
                        </div>

                        <div class="social-embed-wrapper mt-4">
                            <blockquote class="tiktok-embed" cite="https://www.tiktok.com/@dunggonstead"
                                data-unique-id="dunggonstead" data-embed-type="creator"
                                style="max-width: 100%; min-width: 288px; width: 100%; margin: 0; padding: 0;">
                                <section>
                                    <a target="_blank"
                                        href="https://www.tiktok.com/@dunggonstead?refer=creator_embed">@dunggonstead</a>
                                </section>
                            </blockquote>
                            <script async src="https://www.tiktok.com/embed.js"></script>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
@endsection
@push('js')
    <script>
        document.querySelectorAll('.review-photo').forEach(function(button) {
            button.addEventListener('click', function() {
                var modal = document.getElementById('reviewModal');
                var img = modal.querySelector('.modal-body img');
                img.src = button.dataset.image;
                img.alt = button.dataset.name;
                modal.querySelector('.modal-title').textContent = button.dataset.name;
                bootstrap.Modal.getOrCreateInstance(modal).show();
            });
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://npmcdn.com/flatpickr/dist/l10n/vn.js"></script>
    <script src="{{ versionResource('assets/client/js/contact.js') }}" defer></script>
@endpush
