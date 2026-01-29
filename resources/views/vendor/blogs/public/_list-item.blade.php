<li>
    <div class="image_block">
        <img src="{{ $blog->present()->image(222, null, ['quality' => config('croppa.quality')]) }}" srcset="{{ $blog->present()->image(222, null, ['quality' => config('croppa.quality')]) . ' 1x ,' . $blog->present()->image(222 * 2, null, ['quality' => config('croppa.quality')]) . ' 2x' }}" alt="{{ $blog->title }}" title="{{ $blog->title }}" width="222" height="222"/>
    </div>
    <div class="info_block">
        <div class="title_block">{{ $blog->title }}</div>
        @empty(!$blog->summary)
        <div class="text_block">{!! nl2br($blog->summary) !!}</div>
    @endempty
    </div>
</li>