@php($hotline = __('contact.info.branch_1.phones')[0])
<section class="hero-modern section-bg">
    <div class="container">
        <div class="hero-media" id="hero-slider" role="region" aria-roledescription="carousel" aria-label="@lang('master_pages.hero.img_alt')">
            <div class="hero-track">
                @foreach ([1, 2, 3] as $i)
                    <div class="hero-slide">
                        <img src="{{ asset("assets/client/images/slide/hero_startframe_$i.jpg") }}" class="hero-img hero-img-{{ $i }}"
                            alt="@lang('master_pages.hero.img_alt')" draggable="false" @if ($loop->first) fetchpriority="high" @endif>
                    </div>
                @endforeach
            </div>
            <div class="hero-dots">
                @foreach ([1, 2, 3] as $i)
                    <button type="button" aria-label="{{ $i }} / 3" @if ($loop->first) aria-current="true" @endif></button>
                @endforeach
            </div>
            <button class="hero-arrow hero-arrow-prev" type="button" aria-label="@lang('master_pages.hero.previous')"><i
                    class="bi bi-chevron-left" aria-hidden="true"></i></button>
            <button class="hero-arrow hero-arrow-next" type="button" aria-label="@lang('master_pages.hero.next')"><i
                    class="bi bi-chevron-right" aria-hidden="true"></i></button>
        </div>

        <div class="hero-panel">
            <div class="hero-text">
                <span class="hero-tagline">@lang('master_pages.hero.subtitle')</span>
                <h1>@lang('master_pages.hero.title')</h1>
                <p>@lang('contact.header.subtitle')</p>
                <ul class="hero-points">
                    @foreach ([1, 2, 3] as $i)
                        <li><i class="bi bi-check-circle-fill" aria-hidden="true"></i> @lang("about_us.mission.items.$i")</li>
                    @endforeach
                </ul>
            </div>
            <div class="hero-actions">
                <a href="#dat-lich" class="brand-btn hero-cta"><i class="bi bi-calendar-check" aria-hidden="true"></i> @lang('master_pages.button.book')</a>
                <a href="tel:{{ str_replace(' ', '', $hotline) }}" class="brand-btn brand-btn-outline"><i class="bi bi-telephone-fill" aria-hidden="true"></i> {{ $hotline }}</a>
            </div>
        </div>
    </div>
</section>
@push('js')
    <script src="{{ asset('assets/client/js/hero-slider.js') }}?v={{ filemtime(public_path('assets/client/js/hero-slider.js')) }}"></script>
@endpush
