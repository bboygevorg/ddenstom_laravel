<ul class="promotions_list">
    @foreach ($items as $promotion)
        @include('promotions::public._list-item')
    @endforeach
</ul>
