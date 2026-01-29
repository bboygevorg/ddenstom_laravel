@if ($model->images->count() > 0)
    @php
        $imagesArray = [];
    @endphp
    <ul>
        @foreach ($model->images as $image)
            @php
                $imagesArray[] = ['src' => $image->present()->image()];
            @endphp
            @if ($loop->iteration <= 6)
                @include('files::public._image-list-item')
            @endif
        @endforeach
    </ul>

    @push('js')
        <script>
            const galleryImages = {!! json_encode($imagesArray) !!};
        </script>
    @endpush
@endif
