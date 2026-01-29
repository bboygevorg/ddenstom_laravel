<li>
    <a @if (isset($level) && $level < 3) class="{{ $menulink->items->count() > 0 ? 'submenu_btn' : '' }}" @endif
        href="{{ url($menulink->href) }}"
        @if ($menulink->target === '_blank') target="_blank"
        rel="noopener noreferrer" @endif>{{ $menulink->title }}</a>
    @if ($menulink->items->count() > 0)
        @if (isset($level))
            <ul @if ($level < 3) class="submenu_list" @endif>
                @foreach ($menulink->items as $childMenuLink)
                    @include('menus::public._item', ['menulink' => $childMenuLink, 'level' => $level + 1])
                @endforeach
            </ul>
        @else
            <ul>
                @foreach ($menulink->items as $childMenuLink)
                    @include('menus::public._item', ['menulink' => $childMenuLink])
                @endforeach
            </ul>
        @endif
    @endif
</li>
