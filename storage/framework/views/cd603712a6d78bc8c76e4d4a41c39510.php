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
        <?php if($page->publishedSections->count() > 0): ?>
            <?php $__currentLoopData = $page->publishedSections; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $section): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php echo $__env->make($templateDir . '._section-' . ($section->template ?? 'default'), \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php endif; ?>
        <?php echo $__env->make('contacts::public._contact-us-block',['model'=>$page], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('pages::public.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\ddenstom_laravel\resources\views/vendor/pages/public/home.blade.php ENDPATH**/ ?>