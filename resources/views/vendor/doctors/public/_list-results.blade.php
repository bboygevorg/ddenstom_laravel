<ul class="doctor-list-results-list">
    @foreach ($items as $doctor)
        <li class="doctor-list-results-item">
            <a class="doctor-list-results-item-link" href="{{ $doctor->uri() }}" title="{{ $doctor->title }}">
                <span class="doctor-list-results-item-title">{{ $doctor->title }}</span>
            </a>
        </li>
    @endforeach
</ul>
