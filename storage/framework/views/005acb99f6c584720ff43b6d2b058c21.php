<div class="about_section">
    <div class="page_container">
        <div class="page_row">
            <div class="image_block">
                <picture class="image_inner">
                    <source media="(min-width:480px)" width="530" height="530"
                        srcset="<?php echo e($section->present()->image(530, null, ['quality' => config('croppa.quality')]) . ' 1x ,' . $section->present()->image(530 * 2, null, ['quality' => config('croppa.quality')]) . ' 2x'); ?>">
                    <img src="<?php echo e($section->present()->image(374, null, ['quality' => config('croppa.quality')])); ?>" width="374" height="374" alt="" title="" />
                    <!--size x2-->
                </picture>
            </div>
            <div class="info_block">
                <h2 class="section_title"><?php echo e($section->title); ?></h2>
                <div class="section_subtitle"><?php echo nl2br($section->sub_title); ?></div>
                <div class="description_block"><?php echo nl2br($section->summary); ?></div>
                <ul class="stats_list">
                    <?php if(config('typicms.clients_count')): ?>
                    <li>
                        <div class="stat_count" data-start="1" data-count="<?php echo e(config('typicms.clients_count')); ?>" data-finish="+<?php echo e(config('typicms.clients_count')); ?>">1</div>
                        <div class="stat_type"><?php echo app('translator')->get('Clients'); ?></div>
                    </li>
                    <?php endif; ?>
                    <?php if(config('typicms.doctors_count')): ?>
                    <li>
                        <div class="stat_count" data-start="1" data-count="<?php echo e(config('typicms.doctors_count')); ?>" data-finish="+<?php echo e(config('typicms.doctors_count')); ?>">1</div>
                        <div class="stat_type"><?php echo app('translator')->get('Doctors'); ?></div>
                    </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </div>
</div><?php /**PATH C:\xampp\htdocs\ddenstom_laravel\resources\views/vendor/pages/public//_section-about.blade.php ENDPATH**/ ?>