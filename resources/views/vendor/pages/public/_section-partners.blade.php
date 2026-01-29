@if (
    ($partners = Partners::published()->order()->get()) and
        $partners->count() > 0)
    <div class="partners_section">
        <div class="page_container">
            <h2 class="section_title">{{ $section->title }}</h2>
            <div class="section_subtitle">{!! nl2br($section->sub_title) !!}</div>
            <div class="partners_slider">
                @include('partners::public._list', ['items' => $partners])
            </div>
        </div>
    </div>
@endif
