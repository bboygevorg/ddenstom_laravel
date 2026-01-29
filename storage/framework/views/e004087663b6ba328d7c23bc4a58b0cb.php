<li class="nav-sidebar-item sidebar-item-<?php echo e($item->id); ?> <?php echo e($item->state); ?> <?php if($item->hasItems()): ?> treeview <?php endif; ?>">
    <a class="nav-sidebar-item-link <?php if($item->hasAppend()): ?>hasAppend <?php endif; ?>" href="<?php echo e($item->route); ?>">
        <span class="nav-sidebar-item-link-icon icon">
            <?php echo $item->icon ?? '<svg width="1em" height="1em" viewBox="0 0 16 16" class="bi bi-box" fill="currentColor" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M8.186 1.113a.5.5 0 0 0-.372 0L1.846 3.5 8 5.961 14.154 3.5 8.186 1.113zM15 4.239l-6.5 2.6v7.922l6.5-2.6V4.24zM7.5 14.762V6.838L1 4.239v7.923l6.5 2.6zM7.443.184a1.5 1.5 0 0 1 1.114 0l7.129 2.852A.5.5 0 0 1 16 3.5v8.662a1 1 0 0 1-.629.928l-7.185 2.874a.5.5 0 0 1-.372 0L.63 13.09a1 1 0 0 1-.63-.928V3.5a.5.5 0 0 1 .314-.464L7.443.184z"/></svg>'; ?>

        </span>
        <div class="nav-sidebar-item-link-label"><?php echo e($item->name); ?></div>

        <?php if($item->hasBadge()): ?>
            <?php $__currentLoopData = $item->badges; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $badge): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php echo $badge->render(); ?>

            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php endif; ?>

        <?php if($item->hasItems()): ?><i class="<?php echo e($item->toggleIcon ?? 'fa fa-angle-left'); ?> pull-right"></i><?php endif; ?>
    </a>

    <?php if($item->hasAppend()): ?>
        <?php $__currentLoopData = $item->appends; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $append): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php echo $append->render(); ?>

        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php endif; ?>

    <?php if($item->hasItems()): ?>
        <ul class="treeview-menu">
            <?php $__currentLoopData = $item->getItems(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php echo $__env->make('sidebar::item', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
    <?php endif; ?>
</li>
<?php /**PATH C:\xampp\htdocs\ddenstom_laravel\resources\views/vendor/sidebar/item.blade.php ENDPATH**/ ?>