@if ($section->works->count() > 0)
    <div class="property_section">
        <div class="page_container">
            <h2 class="section_title">{{ $section->title }}</h2>
            <div class="section_subtitle">{!! nl2br($section->sub_title) !!}</div>
            <div class="equipments_slider">
                @includeWhen($section->works->count() > 0, 'works::public._list', ['items' => $section->works])
            </div>
        </div>
@endif