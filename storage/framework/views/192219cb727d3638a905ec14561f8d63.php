<li>
    <a <?php if(isset($level) && $level < 3): ?> class="<?php echo e($menulink->items->count() > 0 ? 'submenu_btn' : ''); ?>" <?php endif; ?>
        href="<?php echo e(url($menulink->href)); ?>"
        <?php if($menulink->target === '_blank'): ?> target="_blank"
        rel="noopener noreferrer" <?php endif; ?>><?php echo e($menulink->title); ?></a>
    <?php if($menulink->items->count() > 0): ?>
        <?php if(isset($level)): ?>
            <ul <?php if($level < 3): ?> class="submenu_list" <?php endif; ?>>
                <?php $__currentLoopData = $menulink->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $childMenuLink): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php echo $__env->make('menus::public._item', ['menulink' => $childMenuLink, 'level' => $level + 1], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        <?php else: ?>
            <ul>
                <?php $__currentLoopData = $menulink->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $childMenuLink): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php echo $__env->make('menus::public._item', ['menulink' => $childMenuLink], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        <?php endif; ?>
    <?php endif; ?>
</li>
<?php /**PATH C:\xampp\htdocs\ddenstom_laravel\resources\views/vendor/menus/public/_item.blade.php ENDPATH**/ ?>