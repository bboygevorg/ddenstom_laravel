
<li><a href="{{url($menulink->href)}}"  @if ($menulink->target === '_blank') target="_blank"  @endif class="{{ $menulink->class ? $menulink->class : '' }}"> {{ $menulink->title }}</a></li>

