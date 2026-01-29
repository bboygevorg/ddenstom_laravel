<div class="swiper-slide">
    <a href="<?php echo e($doctor->uri()); ?>" class="doctor_block">
        <span class="image_block">
            <img src="<?php echo e($doctor->present()->image(140, null, ['quality' => config('croppa.quality')])); ?>" srcset="<?php echo e($doctor->present()->image(140, null, ['quality' => config('croppa.quality')]) . ' 1x ,' . $doctor->present()->image(140 * 2, null, ['quality' => config('croppa.quality')]) . ' 2x'); ?>" alt="<?php echo e($doctor->image?->alt_attribute); ?>" title="<?php echo e($doctor->title); ?>" width="140" height="140"/>
        </span>
        <span class="doctor_name"><?php echo e($doctor->title); ?></span>
        <span class="doctor_position"><?php echo e($doctor->work_position); ?></span>
        <span class="doctor_link"><?php echo app('translator')->get("View the doctor's work"); ?></a>
    </a>
</div><?php /**PATH C:\xampp\htdocs\ddenstom_laravel\resources\views/vendor/doctors/public/_list-item-home.blade.php ENDPATH**/ ?>