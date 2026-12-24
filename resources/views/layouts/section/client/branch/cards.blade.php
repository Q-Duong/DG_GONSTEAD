@foreach (config('branches') as $key => $branch)
    <div class="apple-contact-card">
        <div class="apple-contact-icon"><i class="bi {{ $loop->first ? 'bi-building' : 'bi-geo-alt-fill' }}"></i></div>
        <div class="apple-contact-info">
            <h4 class="text-primary">@lang("contact.info.$key.name")</h4>
            <p><i class="bi bi-pin-map text-muted me-2"></i><a href="{{ $branch['map_link'] }}" target="_blank" rel="noopener"
                    class="text-decoration-none text-reset">@lang("contact.info.$key.address")</a></p>
            <p><i class="bi bi-telephone text-muted me-2"></i>
                @foreach (__("contact.info.$key.phones") as $phone)
                    <a href="tel:{{ str_replace(' ', '', $phone) }}"
                        class="text-decoration-none text-dark fw-bold text-nowrap">{{ $phone }}</a>{{ $loop->last ? '' : ' -' }}
                @endforeach
            </p>
        </div>
    </div>
@endforeach
