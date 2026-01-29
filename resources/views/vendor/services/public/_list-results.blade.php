<ul class="results_list">
    @foreach ($items as $service)
        <li>
            <div class="result_info">
                <div class="result_title">{{ $service->title }}</div>
                @empty(!$service->summary)
                    <div class="standard_text">{!! nl2br($service->summary) !!}</div>
                @endempty
            </div>
            <a href="{{ $service->uri() }}" class="result_link">@lang('Learn more')</a>
        </li>
    @endforeach
</ul>
