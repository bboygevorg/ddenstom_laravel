@if (TypiCMS::hasLogo())
    @if (isset($page) && $page['is_home'] != '1')
        <a href="{{ TypiCMS::homeUrl() }}">{{ TypiCMS::title() }}
    @endif
    <img src="{{ Storage::url('settings/' . config('typicms.image')) }}" alt="{{ TypiCMS::title() }}"
        title="{{ TypiCMS::title() }}" width="320" height="181" />
    @if (isset($page) && $page['is_home'] != '1')
        </a>
    @endif
@else
    {{ TypiCMS::title() }}
@endif
