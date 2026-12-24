@extends('layouts.default')
@section('title', __('blog.seo.title'))
@section('seo_description', __('blog.seo.description'))

@section('content')
    <section class="page-header-section section-padding section-bg">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center">
                    <h2 class="mb-0">@lang('master_pages.header.blog')</h2>
                </div>
            </div>
        </div>
    </section>

    <section class="news-section section-padding" id="section_news_list">
        <div class="container">
            @include('layouts.section.client.press_news')
        </div>
    </section>
@endsection
