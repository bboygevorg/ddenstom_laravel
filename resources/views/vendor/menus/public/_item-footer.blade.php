<li>
    <a href="{{ $menulink->items->count() > 0 ? '#' : url($menulink->href) }}"
        @if ($menulink->target === '_blank') target="_blank" rel="noopener noreferrer" @endif>
        {{ $menulink->title }}
    </a>
    @if ($menulink->items->count() > 0)
        <ul>
            @foreach ($menulink->items as $menulink)
                @include('menus::public._item', ['menulink' => $menulink])
            @endforeach
        </ul>
    @endif
</li>
