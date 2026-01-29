@if ($model->images->count() > 0)
    <div class="guaranty_section">
        <div class="page_container">
            <h3 class="small_subtitle">{{ $model->gallery_title }}</h3>
            <div class="standard_text">{{ $model->gallery_sub_title }}</div>
            <div class="gallery_list">
                <div class="swiper-wrapper">
                    @foreach ($model->images as $image)
                    <div class="swiper-slide">
                        <a href="{{ $image->present()->image(345, null, ['quality' => config('croppa.quality')]) }}" data-fancybox="gallery_images" aria-label="gallery image {{ $loop->iteration }}">
                            <img src="{{ $image->present()->image(345, null, ['quality' => config('croppa.quality')]) }}" srcset="{{ $image->present()->image(345, null, ['quality' => config('croppa.quality')]) . ' 1x ,' . $image->present()->image(345 * 2, null, ['quality' => config('croppa.quality')]) . ' 2x' }}" alt="" title="" width="345" height="184"/>
                        </a>
                    </div>
                    @endforeach
                </div>
                 @php
        $gallerypage = Pages::where('template', 'gallery')
            ->get()
            ->first();
    @endphp
    @if($gallerypage)
     <a href="{{url($gallerypage->uri())}}" class="view_more">@lang('All works')</a>
    @endif
               
                <button class="swiper-prev icon_left" aria-label="previous slide"></button>
                <button class="swiper-next icon_right" aria-label="next slide"></button>
            </div>
        </div>
    </div>
@endif
