<ul class="certificate-list-results-list">
    @foreach ($items as $certificate)
        <li class="certificate-list-results-item">
            <a class="certificate-list-results-item-link" href="{{ $certificate->uri() }}" title="{{ $certificate->title }}">
                <span class="certificate-list-results-item-title">{{ $certificate->title }}</span>
            </a>
        </li>
    @endforeach
</ul>
