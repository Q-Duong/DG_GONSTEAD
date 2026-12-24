{{-- Hai nhóm bệnh lý, dùng chung cho Trang chủ và trang Dịch vụ --}}
<div class="service-grid">
    @foreach ([['dau-cap', 'dau-cap.jpg', 'service-acute', 'bi-lightning-charge-fill'], ['man-tinh', 'co-xuong-khop.jpg', 'service-chronic', 'bi-activity']] as [$group, $image, $class, $icon])
        <article class="service-card {{ $class }}">
            <div class="service-photo">
                <img src="{{ asset('assets/client/images/services/' . $image) }}" alt="{{ rtrim(__("services.bento.$group.title"), ':') }}" loading="lazy">
            </div>
            <div class="service-body">
                <span class="service-icon" aria-hidden="true"><i class="bi {{ $icon }}"></i></span>
                <h3>{{ rtrim(__("services.bento.$group.title"), ':') }}</h3>
                <ul>
                    @foreach (__("services.bento.$group.items") as $item)
                        <li><i class="bi bi-check-circle-fill" aria-hidden="true"></i> <span>{{ $item }}</span></li>
                    @endforeach
                </ul>
            </div>
        </article>
    @endforeach
</div>
