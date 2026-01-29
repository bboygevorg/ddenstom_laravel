<div class="swiper-wrapper">
    <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $work): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php echo $__env->make('works::public._list-item', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<?php if($section->works->count() > 4): ?>
    <button class="swiper-prev icon_left" aria-label="previous slide"></button>
    <button class="swiper-next icon_right" aria-label="next slide"></button>
<?php endif; ?>
</div>
<?php /**PATH C:\xampp\htdocs\ddenstom_laravel\resources\views/vendor/works/public/_list.blade.php ENDPATH**/ ?>