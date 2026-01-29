<div class="swiper-wrapper">
    @foreach ($items as $slide)
        @include('slides::public._list-item')
    @endforeach
</div>
@if ($items->count() > 1)
    <div class="slider_dots"></div>
@endif
