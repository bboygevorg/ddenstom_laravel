<li>
    <a href="<?php echo e($menulink->items->count() > 0 ? '#' : url($menulink->href)); ?>"
        <?php if($menulink->target === '_blank'): ?> target="_blank" rel="noopener noreferrer" <?php endif; ?>>
        <?php echo e($menulink->title); ?>

    </a>
    <?php if($menulink->items->count() > 0): ?>
        <ul>
            <?php $__currentLoopData = $menulink->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $menulink): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php echo $__env->make('menus::public._item', ['menulink' => $menulink], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
    <?php endif; ?>
</li>
<?php /**PATH C:\xampp\htdocs\ddenstom_laravel\resources\views/vendor/menus/public/_item-footer.blade.php ENDPATH**/ ?>