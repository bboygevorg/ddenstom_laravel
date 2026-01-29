<li>
    <a href="<?php echo e($service->uri()); ?>" class="service_block">
        <span class="image_block">
            <picture>
                <source media="(min-width:480px)" width="345" height="238"
                    srcset="<?php echo e($service->present()->image(345, null, ['quality' => config('croppa.quality')]) . ' 1x ,' . $service->present()->image(345 * 2, null, ['quality' => config('croppa.quality')]) . ' 2x'); ?>">
                <img src="<?php echo e($service->present()->image(374, null, ['quality' => config('croppa.quality')])); ?>"
                    width="178" height="123" alt="<?php echo e($service->image?->alt_attribute); ?>"
                    title="<?php echo e($service->title); ?>" /> <!--size x2-->
            </picture>
        </span>
        <span class="service_name"><?php echo e($service->title); ?></span>
        <span class="description_block"><?php echo nl2br($service->summary); ?></span>
        <span class="service_link"><?php echo app('translator')->get('Learn more'); ?></span>
    </a>
    <?php if(@$loop->last && isset($action) && $items->count() > 7): ?>
    <div class="actions_block">
        <?php if(TypiCMS::getPageLinkedToModule('services')): ?>
            <a href="<?php echo e(url(TypiCMS::getPageLinkedToModule('services')->uri())); ?>"><?php echo app('translator')->get('All services'); ?></a>
        <?php endif; ?>
        <?php if(TypiCMS::getPageLinkedToModule('contacts')): ?>
            <a href="<?php echo e(url(TypiCMS::getPageLinkedToModule('contacts')->uri())); ?>"><?php echo app('translator')->get('Contact us'); ?></a>
        <?php endif; ?>
    </div>
<?php endif; ?>
</li>
<?php /**PATH C:\xampp\htdocs\ddenstom_laravel\resources\views/vendor/services/public/_list-item.blade.php ENDPATH**/ ?>