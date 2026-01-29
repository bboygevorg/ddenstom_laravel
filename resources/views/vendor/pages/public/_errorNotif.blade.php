@if ($errors->any())
    <div class="page_messages">
        <div class="message_block success_message">
            <img src="{{ asset('img/error.png') }}" alt="" title="" width="48" height="48" />
            @foreach ($errors->all() as $message)
                <span class="message_text">{{ __($message) }}</span>
            @endforeach
            <span class="message_remove icon_close"><span>
        </div>
    </div>
@endif
