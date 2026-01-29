@if (
    ($doctors = Doctors::published()->where('show_on_home_page', 1)->order()->get()) and
        $doctors->count() > 0)
    <div class="doctors_section">
        <div class="page_container">
            <h2 class="section_title">{{ $section->title }}</h2>
            <div class="section_subtitle">{!! nl2br($section->sub_title) !!}</div>
            <div class="doctors_slider">
                @include('doctors::public._list-home', ['items' => $doctors])
            </div>
        </div>
    </div>
@endif
