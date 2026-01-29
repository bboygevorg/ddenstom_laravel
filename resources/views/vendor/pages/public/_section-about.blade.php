<div class="about_section">
    <div class="page_container">
        <div class="page_row">
            <div class="image_block">
                <picture class="image_inner">
                    <source media="(min-width:480px)" width="530" height="530"
                        srcset="{{ $section->present()->image(530, null, ['quality' => config('croppa.quality')]) . ' 1x ,' . $section->present()->image(530 * 2, null, ['quality' => config('croppa.quality')]) . ' 2x' }}">
                    <img src="{{ $section->present()->image(374, null, ['quality' => config('croppa.quality')])}}" width="374" height="374" alt="" title="" />
                    <!--size x2-->
                </picture>
            </div>
            <div class="info_block">
                <h2 class="section_title">{{ $section->title }}</h2>
                <div class="section_subtitle">{!! nl2br($section->sub_title) !!}</div>
                <div class="description_block">{!! nl2br($section->summary) !!}</div>
                <ul class="stats_list">
                    @if (config('typicms.clients_count'))
                    <li>
                        <div class="stat_count" data-start="1" data-count="{{ config('typicms.clients_count') }}" data-finish="+{{ config('typicms.clients_count') }}">1</div>
                        <div class="stat_type">@lang('Clients')</div>
                    </li>
                    @endif
                    @if (config('typicms.doctors_count'))
                    <li>
                        <div class="stat_count" data-start="1" data-count="{{ config('typicms.doctors_count') }}" data-finish="+{{ config('typicms.doctors_count') }}">1</div>
                        <div class="stat_type">@lang('Doctors')</div>
                    </li>
                    @endif
                </ul>
            </div>
        </div>
    </div>
</div>