<ul class="doctors_list">
    @foreach ($items as $doctor)
        @include('doctors::public._list-item')
    @endforeach
</ul>