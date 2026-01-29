<ul class="equipment_list">
    @foreach ($items as $equipment)
        @include('equipments::public._list-item')
    @endforeach
</ul>
