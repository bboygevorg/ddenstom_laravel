@if ($name == 'header')
    @if ($menu = Menus::getMenu($name))
        @if (($menulinks = $menu->menulinks) and $menulinks->count() > 0)
        <ul class="main_menu" data-all="@lang('All')">
            @foreach ($menulinks as $menulink)
                @include('menus::public._item', ['menulink' => $menulink, 'level' => 1])
            @endforeach
        </ul>

        <div class="contacts_menu">
            <a href="tel:{{ config('typicms.phone_number') }}" class="info_block_mobile icon_phone"> {{ config('typicms.phone_number') }}</a>
        </div>

        
        <div class="contacts_menu">
          <span class="info_block_mobile icon_pin">{{ config('typicms.' . config('app.locale') . '.address') }}</span>
        </div>
        @endif
    @endif
@elseif($name == 'social')
    @if ($menu = Menus::getMenu($name))
        @if ($menu->menulinks->count() > 0)
            <ul class="socials_list">
                @foreach ($menu->menulinks as $menulink)
                    @include('menus::public._item-social')
                @endforeach
            </ul>
        @endif
    @endif
@elseif($name == 'footer')
    @if ($menu = Menus::getMenu($name))
        @if ($menu->menulinks->count() > 0)
            <div class="footer_menu">
                <ul>
                    @foreach ($menu->menulinks as $menulink)
                        @include('menus::public._item-footer')
                    @endforeach
                </ul>
            </div>
        @endif
    @endif
@endif
