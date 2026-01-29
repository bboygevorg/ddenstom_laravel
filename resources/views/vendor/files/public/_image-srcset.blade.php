<img src="{{ $image->present()->image($size, null, ['quality' => config('croppa.quality')]) }}"
    srcset="{{ $image->present()->image($size, null, ['quality' => config('croppa.quality')]) }} 1x, {{ $image->present()->image($size * 2, null, ['quality' => config('croppa.quality')]) }} 2x"
    width="{{ $width }}" height="{{ $height }}" alt="{{ $image->title }}" title="{{ $image->title }}" />
