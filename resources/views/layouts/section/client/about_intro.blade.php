{{-- Khối "Về chúng tôi", dùng chung cho Trang chủ và trang Về chúng tôi --}}
@php($sep = App::getLocale() == 'en' ? ',' : '.')
<section class="section-padding intro-modern">
    <div class="container">
        <div class="intro-grid">
            <div class="intro-video">
                <video controls autoplay playsinline muted loop aria-label="@lang('about_us.video_alt')">
                    <source src="{{ asset('storage/DG-Gonstead.mp4') }}" type="video/mp4">
                </video>
            </div>

            <div class="intro-content">
                <span class="intro-eyebrow">@lang('about_us.intro.company_name')</span>
                <h2>@lang('master_pages.header.aboutUs')</h2>
                <p class="intro-lead">@lang('about_us.intro.desc')</p>

                <div class="intro-mission">
                    <div class="intro-mission-body">
                        <h3>@lang('about_us.mission.title')</h3>
                        <p>@lang('about_us.mission.desc')</p>
                        <ul>
                            @foreach (__('about_us.mission.items') as $item)
                                <li><i class="bi bi-check-circle-fill" aria-hidden="true"></i> <span>{{ $item }}</span></li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="intro-stats">
                        @foreach ([['establish', 2024, false], ['staff', 30, true], ['patient', 18000, true]] as [$key, $number, $plus])
                            <div class="counter-thumb">
                                <strong><span class="counter-number" data-from="1" data-to="{{ $number }}" data-speed="1000"
                                        @if ($plus) data-separator="{{ $sep }}" @endif>{{ $plus ? number_format($number, 0, '', $sep) : $number }}</span>{{ $plus ? '+' : '' }}</strong>
                                <span class="intro-stat-label">@lang("about_us.stats.$key")</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
