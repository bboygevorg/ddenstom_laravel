<div class="swiper-slide">
    <a href="<?php echo e($work->present()->image(345, null, ['quality' => config('croppa.quality')])); ?>" data-fancybox="gallery" class="equipment_block">
        <span class="image_block">
            <img src="<?php echo e($work->present()->image(345, null, ['quality' => config('croppa.quality')])); ?>" srcset="<?php echo e($work->present()->image(345, null, ['quality' => config('croppa.quality')]) . ' 1x ,' . $work->present()->image(345 * 2, null, ['quality' => config('croppa.quality')]) . ' 2x'); ?>" alt="<?php echo e($work->image?->alt_attribute); ?>" title="<?php echo e($work->title); ?>" width="345" height="386"/>
        </span>
        <span class="name_block"><?php echo e($work->title); ?></span>
        <span class="description_block"><?php echo nl2br($work->summary); ?></span>
    </a>
</div><?php /**PATH C:\xampp\htdocs\ddenstom_laravel\resources\views/vendor/works/public/_list-item.blade.php ENDPATH**/ ?>