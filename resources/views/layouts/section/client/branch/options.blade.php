@foreach (config('branches') as $key => $branch)
    <option value="@lang("contact.info.$key.name")">@lang("contact.info.$key.name")</option>
@endforeach
