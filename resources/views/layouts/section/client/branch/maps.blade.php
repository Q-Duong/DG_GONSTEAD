<div class="branch-maps">
    <div class="branch-maps-tabs" role="group" aria-label="@lang('contact.map.label')">
        @foreach (config('branches') as $key => $branch)
            <button type="button" class="pill-tab" data-map="{{ $key }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}">
                {{ str_replace('DG Gonstead ', '', __("contact.info.$key.name")) }}
            </button>
        @endforeach
    </div>

    @foreach (config('branches') as $key => $branch)
        <div class="branch-map" data-map="{{ $key }}" @if (!$loop->first) hidden @endif>
            {{-- Bản đồ chỉ tải khi khách chọn cơ sở, để trang nhẹ hơn --}}
            <iframe {{ $loop->first ? 'src' : 'data-src' }}="{{ $branch['map_embed'] }}" title="@lang("contact.info.$key.name")" allowfullscreen=""
                loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            <div class="branch-map-info">
                <strong>@lang("contact.info.$key.name")</strong>
                <p><i class="bi bi-geo-alt" aria-hidden="true"></i> <span>@lang("contact.info.$key.address")</span></p>
                <p><i class="bi bi-telephone" aria-hidden="true"></i>
                    <span class="phone-list">
                        @foreach (__("contact.info.$key.phones") as $phone)
                            <a href="tel:{{ str_replace(' ', '', $phone) }}">{{ $phone }}</a>
                        @endforeach
                    </span>
                </p>
                <p><i class="bi bi-clock" aria-hidden="true"></i> <span>@lang('contact.info.hours_detail')</span></p>
                <a href="{{ $branch['map_link'] }}" target="_blank" rel="noopener" class="brand-btn brand-btn-outline">
                    <i class="bi bi-geo-alt-fill" aria-hidden="true"></i> @lang('contact.map.directions')
                </a>
            </div>
        </div>
    @endforeach
</div>
@push('js')
    <script>
        document.querySelectorAll('.branch-maps').forEach(function(box) {
            var tabs = box.querySelectorAll('.pill-tab');
            tabs.forEach(function(tab) {
                tab.addEventListener('click', function() {
                    tabs.forEach(function(t) {
                        t.setAttribute('aria-pressed', t === tab);
                    });
                    box.querySelectorAll('.branch-map').forEach(function(map) {
                        map.hidden = map.dataset.map !== tab.dataset.map;
                        var frame = map.querySelector('iframe');
                        if (!map.hidden && frame.dataset.src) {
                            frame.src = frame.dataset.src;
                            frame.removeAttribute('data-src');
                        }
                    });
                });
            });
        });
    </script>
@endpush
