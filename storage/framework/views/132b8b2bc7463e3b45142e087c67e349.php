<div class="swiper-wrapper">
    <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $slide): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php echo $__env->make('slides::public._list-item', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<?php if($items->count() > 1): ?>
    <div class="slider_dots"></div>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\ddenstom_laravel\resources\views/vendor/slides/public/_list.blade.php ENDPATH**/ ?>