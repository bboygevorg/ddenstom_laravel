<li class="sidebar-panel sidebar-panel-<?php echo e($group->id); ?>">
    <?php if($group->shouldShowHeading()): ?>
        <a class="sidebar-title <?php if(config('typicms.user.menus_'.$group->id.'_collapsed')): ?>collapsed <?php endif; ?>" href="#<?php echo e($group->id); ?>" data-bs-toggle="collapse">
            <div><?php echo e($group->name); ?></div>
        </a>
    <?php endif; ?>
    <ul class="nav-sidebar panel-collapse collapse <?php if(! Config::get('typicms.user.menus_'.$group->id.'_collapsed')): ?>show <?php endif; ?>" id="<?php echo e($group->id); ?>">
        <?php $__currentLoopData = $group->getItems(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php echo $item->render(); ?>

        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </ul>
</li>
<?php /**PATH C:\xampp\htdocs\ddenstom_laravel\resources\views/vendor/sidebar/group.blade.php ENDPATH**/ ?>