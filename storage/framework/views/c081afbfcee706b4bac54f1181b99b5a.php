<?php $__env->startPush('css'); ?>
    <link rel="stylesheet" href="<?php echo e(Vite::asset('resources/scss/fancybox.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(Vite::asset('resources/scss/swiper.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(Vite::asset('resources/scss/index.scss')); ?>">
    <link rel="stylesheet" media="screen and (min-width: 1025px)" href="<?php echo e(Vite::asset('resources/scss/index-l.scss')); ?>">
    <link rel="stylesheet" media="screen and (max-width: 1024px)" href="<?php echo e(Vite::asset('resources/scss/index-m.scss')); ?>">
<?php $__env->stopPush(); ?>
<?php $__env->startPush('js'); ?>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/js/fancybox.js', 'resources/js/includes/swiper.js', 'resources/js/includes/index.js']); ?>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('page'); ?>
    <div class="content">
        <?php if(
            ($serviceprices = Services::published()->order()->get()) and
                $serviceprices->count() > 0): ?>
            <div class="pricelist_section">
                <h1 class="section_title"><?php echo e($page->title); ?></h1>
                <div class="standard_text"><?php echo e($page->sub_title); ?></div>
                <?php $__currentLoopData = $serviceprices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $serv): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if($serv->publishedSections && count($serv->publishedSections) > 0): ?>
                        <div class="list_group">
                            <button class="group_title toggle_btn icon_down"
                                aria-label="<?php echo e($serv->title); ?>"><?php echo e($serv->title); ?></button>
                            <div class="group_inner">
                                <div class="standard_text"><?php echo nl2br($serv->summary); ?></div>

                                <ul class="price_list">
                                    <li class="list_title">
                                        <span><?php echo app('translator')->get('service'); ?></span>
                                        <span><?php echo app('translator')->get('amount'); ?></span>
                                    </li>
                                    <?php $__currentLoopData = $serv->publishedSections; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $section): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <li>
                                            <span><a href="<?php echo e($section->uri()); ?>"><?php echo e($section->title); ?></a></span>
                                            <span><?php echo e($section->amount); ?></span>
                                        </li>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </ul>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php endif; ?>
        <?php if($homepage = Pages::where('is_home', 1)->first()): ?>
            <?php if($servicsection = $homepage->publishedSections->where('template', 'services')->first()): ?>
                <?php echo $__env->make('pages::public._section-services', ['section' => $servicsection], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <?php endif; ?>
        <?php endif; ?>
        <?php echo $__env->make('contacts::public._contact-us-block', ['model' => $page], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('pages::public.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\ddenstom_laravel\resources\views/vendor/pages/public/price-list.blade.php ENDPATH**/ ?>