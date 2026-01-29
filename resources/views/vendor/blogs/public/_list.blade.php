<ul class="info_list">
    @foreach ($items as $blog)
        @include('blogs::public._list-item')
    @endforeach
</ul>
