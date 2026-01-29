<ul class="work-list-results-list">
    @foreach ($items as $work)
        <li class="work-list-results-item">
            <a class="work-list-results-item-link" href="{{ $work->uri() }}" title="{{ $work->title }}">
                <span class="work-list-results-item-title">{{ $work->title }}</span>
            </a>
        </li>
    @endforeach
</ul>
