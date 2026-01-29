@if (Route::has($lang . '::search'))
<div class="search_block">
    <form class="search_form" method="get" action="{{ route($lang . '::search') }}">
        <label class="search_field">
            <input type="text" name="search" id="autocompleteInput" maxlength="200" placeholder="@lang('Search')"
                aria-label="@lang('Search')" autocomplete="off" />
            <div class="search_autocomplete">
                <ul id="autocompleteResultsList"></ul>
            </div>
        </label>
        <button class="search_btn icon_search" type="submit" aria-label="@lang('Search')"></button>
    </form>
</div>
@endif
