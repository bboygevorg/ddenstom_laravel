<?php if($breadcrumbs = Breadcrumbs::render($page, @$model,@$models)): ?>
    <div class="breadcrumbs">
        <div class="page_container">
            <ul>
                <?php $__currentLoopData = $breadcrumbs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $breadcrumb): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if(!$loop->last): ?>
                        <li><a
                                href="<?php echo e($breadcrumb->url ? url($breadcrumb->url) : 'javascript:void(0)'); ?>"><?php echo e($breadcrumb->title); ?></a>
                        </li>
                    <?php else: ?>
                        <li>
                            <div><?php echo e($breadcrumb->title); ?></div>
                        </li>
                    <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    </div>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\ddenstom_laravel\resources\views/vendor/core/public/_breadcrumbs.blade.php ENDPATH**/ ?>