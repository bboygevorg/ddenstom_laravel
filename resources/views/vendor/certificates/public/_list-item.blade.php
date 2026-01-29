<li class="certificate-list-item">
    <a class="certificate-list-item-link" href="{{ $certificate->uri() }}" title="{{ $certificate->title }}">
        <div class="certificate-list-item-title">{{ $certificate->title }}</div>
        <div class="certificate-list-item-image-wrapper">
            <img class="certificate-list-item-image" src="{{ $certificate->present()->image(800, 600) }}" width="400" height="300" alt="{{ $certificate->image?->alt_attribute }}" />
        </div>
    </a>
</li>
