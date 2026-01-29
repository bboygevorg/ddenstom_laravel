<div class="swiper-wrapper">
    @foreach ($items as $doctor)
        @include('doctors::public._list-item-home')
    @endforeach
</div>
@if ($items->count() > 4)
<button class="swiper-prev icon_left" aria-label="previous slide"></button>
<button class="swiper-next icon_right" aria-label="next slide"></button>
@endif