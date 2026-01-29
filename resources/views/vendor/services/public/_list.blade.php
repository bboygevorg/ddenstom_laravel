<ul class="services_list">
    @foreach ($items as $service)
        @include('services::public._list-item')
    @endforeach
</ul>
