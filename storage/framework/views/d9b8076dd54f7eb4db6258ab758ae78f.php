<?php $__env->startPush('css'); ?>
    <link rel="stylesheet" href="<?php echo e(Vite::asset('resources/scss/index.scss')); ?>">
    <link rel="stylesheet" media="screen and (min-width: 1025px)" href="<?php echo e(Vite::asset('resources/scss/index-l.scss')); ?>">
    <link rel="stylesheet" media="screen and (max-width: 1024px)" href="<?php echo e(Vite::asset('resources/scss/index-m.scss')); ?>">
<?php $__env->stopPush(); ?>
<?php $__env->startPush('js'); ?>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/js/includes/index.js']); ?>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('page'); ?>
    <div class="content">
        <div class="about_section">
            <div class="page_container">
                <div class="section_head">
                    <h2 class="section_title"><?php echo e($page->title); ?></h2>
                    <div class="standard_text"><?php echo e($page->sub_title); ?></div>
                </div>

                <div class="page_row">
                    <div class="image_block">
                        <picture class="image_inner">
                            <source media="(min-width:480px)" width="530" height="530"
                                srcset="<?php echo e($page->present()->image(530, null, ['quality' => config('croppa.quality')]) . ' 1x ,' . $page->present()->image(530 * 2, null, ['quality' => config('croppa.quality')]) . ' 2x'); ?>">
                            <img src="<?php echo e($page->present()->image(374, null, ['quality' => config('croppa.quality')])); ?>"
                                width="374" height="374" alt="" title="" />
                        </picture>
                    </div>
                    <div class="info_block">
                        <?php if(empty(!$page->summary)): ?>
                            <div class="standard_text"><?php echo nl2br($page->summary); ?></div>
                        <?php endif; ?>
                        <ul class="stats_list">
                            <?php if(config('typicms.clients_count')): ?>
                                <li>
                                    <div class="stat_count" data-start="1"
                                        data-count="<?php echo e(config('typicms.clients_count')); ?>"
                                        data-finish="+<?php echo e(config('typicms.clients_count')); ?>">1</div>
                                    <div class="stat_type"><?php echo app('translator')->get('Clients'); ?></div>
                                </li>
                            <?php endif; ?>
                            <?php if(config('typicms.doctors_count')): ?>
                                <li>
                                    <div class="stat_count" data-start="1"
                                        data-count="<?php echo e(config('typicms.doctors_count')); ?>"
                                        data-finish="+<?php echo e(config('typicms.doctors_count')); ?>">1</div>
                                    <div class="stat_type"><?php echo app('translator')->get('Doctors'); ?></div>
                                </li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>
                <?php if(empty(!$page->body)): ?>
                    <div class="service_desc"><?php echo $page->present()->body; ?></div>
                <?php endif; ?>
            </div>
        </div>
        <?php echo $__env->make('contacts::public._contact-us-block', ['model' => $page], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('pages::public.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\ddenstom_laravel\resources\views/vendor/pages/public/about-us.blade.php ENDPATH**/ ?>