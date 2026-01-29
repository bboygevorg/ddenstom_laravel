<?php if($name == 'header'): ?>
    <?php if($menu = Menus::getMenu($name)): ?>
        <?php if(($menulinks = $menu->menulinks) and $menulinks->count() > 0): ?>
        <ul class="main_menu" data-all="<?php echo app('translator')->get('All'); ?>">
            <?php $__currentLoopData = $menulinks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $menulink): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php echo $__env->make('menus::public._item', ['menulink' => $menulink, 'level' => 1], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>

        <div class="contacts_menu">
            <a href="tel:<?php echo e(config('typicms.phone_number')); ?>" class="info_block_mobile icon_phone"> <?php echo e(config('typicms.phone_number')); ?></a>
        </div>

        
        <div class="contacts_menu">
          <span class="info_block_mobile icon_pin"><?php echo e(config('typicms.' . config('app.locale') . '.address')); ?></span>
        </div>
        <?php endif; ?>
    <?php endif; ?>
<?php elseif($name == 'social'): ?>
    <?php if($menu = Menus::getMenu($name)): ?>
        <?php if($menu->menulinks->count() > 0): ?>
            <ul class="socials_list">
                <?php $__currentLoopData = $menu->menulinks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $menulink): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php echo $__env->make('menus::public._item-social', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        <?php endif; ?>
    <?php endif; ?>
<?php elseif($name == 'footer'): ?>
    <?php if($menu = Menus::getMenu($name)): ?>
        <?php if($menu->menulinks->count() > 0): ?>
            <div class="footer_menu">
                <ul>
                    <?php $__currentLoopData = $menu->menulinks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $menulink): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php echo $__env->make('menus::public._item-footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>
    <?php endif; ?>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\ddenstom_laravel\resources\views/vendor/menus/public/_menu.blade.php ENDPATH**/ ?>