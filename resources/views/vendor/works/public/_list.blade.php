<div class="swiper-wrapper">
    @foreach ($items as $work)
        @include('works::public._list-item')
    @endforeach
</div>
@if ($section->works->count() > 4)
    <button class="swiper-prev icon_left" aria-label="previous slide"></button>
    <button class="swiper-next icon_right" aria-label="next slide"></button>
@endif
</div>
