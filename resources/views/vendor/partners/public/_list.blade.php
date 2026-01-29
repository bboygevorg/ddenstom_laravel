<div class="swiper-wrapper">
    @foreach ($items as $partner)
        @include('partners::public._list-item')
    @endforeach
</div>
