<div class="swiper-slide">
    <a href="{{ $doctor->uri() }}" class="doctor_block">
        <span class="image_block">
            <img src="{{ $doctor->present()->image(140, null, ['quality' => config('croppa.quality')]) }}" srcset="{{ $doctor->present()->image(140, null, ['quality' => config('croppa.quality')]) . ' 1x ,' . $doctor->present()->image(140 * 2, null, ['quality' => config('croppa.quality')]) . ' 2x' }}" alt="{{ $doctor->image?->alt_attribute }}" title="{{ $doctor->title }}" width="140" height="140"/>
        </span>
        <span class="doctor_name">{{ $doctor->title }}</span>
        <span class="doctor_position">{{ $doctor->work_position }}</span>
        <span class="doctor_link">@lang("View the doctor's work")</a>
    </a>
</div>