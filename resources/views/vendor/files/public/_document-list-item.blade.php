<li>
    <a href="{{ Storage::url($document->path) }}" target="_blank" class="doc_block" rel="noopener noreferrer">
        <span class="doc_icon">
            <img src="{{ asset('css/images/pdf_icon.svg') }}" alt="{{ $document->present()->title }}"
                title="{{ $document->present()->title }}" width="94" height="117" />
        </span>
        <span class="doc_info">
            <span class="doc_title">{{ $document->present()->title }}</span>
            @empty(!$document->description)
                <span class="doc_description">{!! nl2br($document->description) !!}</span>
            @endempty
        </span>
    </a>
</li>
