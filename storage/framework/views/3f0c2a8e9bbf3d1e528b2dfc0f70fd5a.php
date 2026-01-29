<div class="swiper-slide">
    <div class="page_row">
        <div class="info_block">
            <span class="sale_sticker"><?php echo e($slide->sticker_tag); ?></span>
            <div class="section_title"><?php echo e($slide->sticker_title); ?></div>
            <div class="section_subtitle"><?php echo e($slide->title); ?></div>
            <div class="description_block"> <?php echo nl2br($slide->body); ?></div>
            <?php if($slide->url): ?>
            <div class="btn_block"><a href="<?php echo e($slide->present()->url); ?>" class="primary_btn"><?php echo app('translator')->get('Learn more'); ?></a></div>
            <?php endif; ?>
        </div>
        <div class="image_block">
            <picture>
                <source media="(min-width:1025px)" width="709" height="705"
                    srcset="<?php echo e($slide->present()->image(709, null, ['quality' => config('croppa.quality')]) . ' 1x ,' . $slide->present()->image(709 * 2, null, ['quality' => config('croppa.quality')]) . ' 2x'); ?>">
                <source media="(min-width:480px)" width="480" height="478"
                    srcset="<?php echo e($slide->present()->image(480, null, ['quality' => config('croppa.quality')]) . ' 1x ,' . $slide->present()->image(480 * 2, null, ['quality' => config('croppa.quality')]) . ' 2x'); ?>">
                <img src="<?php echo e($slide->present()->image(244, null, ['quality' => config('croppa.quality')])); ?>"
                    width="244" height="202" alt="" title="<?php echo e($slide->present()->title_attribute); ?>" />
                <!--size x2-->
            </picture>
        </div>
    </div>
</div>
<?php /**PATH C:\xampp\htdocs\ddenstom_laravel\resources\views/vendor/slides/public/_list-item.blade.php ENDPATH**/ ?>