<ul class="certificate-list-list">
    @foreach ($items as $certificate)
        @include('certificates::public._list-item')
    @endforeach
</ul>
