<ul class="blog-list-results-list">
    @foreach ($items as $blog)
        <li class="blog-list-results-item">
            <a class="blog-list-results-item-link" href="{{ $blog->uri() }}" title="{{ $blog->title }}">
                <span class="blog-list-results-item-title">{{ $blog->title }}</span>
            </a>
        </li>
    @endforeach
</ul>
