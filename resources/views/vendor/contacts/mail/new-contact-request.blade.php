@component('mail::message')
    @lang('New contact request.')
    @component('mail::panel')
        @foreach (\Illuminate\Support\Arr::except($contact->toArray(), ['id', 'created_at', 'updated_at','g-recaptcha-response']) as $key => $value)
            **{{ __(ucfirst($key)) }}**
            <br />
            {{ $value }}
            <br />
            <br />
        @endforeach
    @endcomponent
@endcomponent
