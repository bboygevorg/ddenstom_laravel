<div class="@if(isset($page->module) && $page->module == 'home') main_section @else info_section @endif">
    <div class="page_container">
            @includeWhen($section->slides->count() > 0, 'slides::public._slider', ['items' => $section->slides])
    </div>
</div>
