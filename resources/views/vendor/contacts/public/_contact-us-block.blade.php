@if (TypiCMS::getPageLinkedToModule('contacts'))
    <div class="contact_form">
        <div class="page_container">
            <h2 class="section_title">@lang('Contact us title')</h2>
            <div class="section_subtitle">@lang('Contact us sub title')</div>
            @include('contacts::_fields-front', ['model' => $model])
        </div>
    </div>
    @push('notification')
        @include('pages::public._notifications', ['successMessage' => 'Your message has been sent'])
    @endpush
@endif
