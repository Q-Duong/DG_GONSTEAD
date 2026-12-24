@foreach (config('branches') as $key => $branch)
    <div class="col-md-6 mb-4">
        <h5 class="fw-bold mb-3">@lang("contact.info.$key.name")</h5>
        <div class="apple-map-container">
            <iframe src="{{ $branch['map_embed'] }}" title="@lang("contact.info.$key.name")" allowfullscreen="" loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
    </div>
@endforeach
