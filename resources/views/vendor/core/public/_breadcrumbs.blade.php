@if ($breadcrumbs = Breadcrumbs::render($page, @$model,@$models))
    <div class="breadcrumbs">
        <div class="page_container">
            <ul>
                @foreach ($breadcrumbs as $breadcrumb)
                    @if (!$loop->last)
                        <li><a
                                href="{{ $breadcrumb->url ? url($breadcrumb->url) : 'javascript:void(0)' }}">{{ $breadcrumb->title }}</a>
                        </li>
                    @else
                        <li>
                            <div>{{ $breadcrumb->title }}</div>
                        </li>
                    @endif
                @endforeach
            </ul>
        </div>
    </div>
@endif
