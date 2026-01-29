@if (
    ($services = Services::published()->where('show_on_home_page', 1)->order()->get()) and
        $services->count() > 0)
    <div class="services_section">
        <div class="page_container">
            <h2 class="section_title">{{ $section->title }}</h2>
            <div class="section_subtitle">{!! nl2br($section->sub_title) !!}</div>
            @include('services::public._list', ['items' => $services,'action'=>true])
        </div>
    </div>
@endif
