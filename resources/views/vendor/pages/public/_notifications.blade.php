@include('pages::public._errorNotif')
@if (session()->has('success'))
    <div class="page_messages">
        <div class="message_block success_message">
            <img src="{{ asset('img/success.png') }}" alt="" title="" width="48" height="48" />
            <span class="message_text">{{ __($successMessage) }}</span>
            <span class="message_remove icon_close"><span>
        </div>
    </div>
@endif
