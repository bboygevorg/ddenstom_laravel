<?php $__env->startSection('title', 'Error 404 – ' . $websiteTitle); ?>

<?php $__env->startSection('bodyClass', 'error-404'); ?>
<?php $__env->startSection('showfutter', false); ?>
<?php $__env->startPush('css'); ?>
    <link rel="stylesheet" href="<?php echo e(Vite::asset('resources/scss/index.scss')); ?>">
    <link rel="stylesheet" media="screen and (min-width: 1025px)" href="<?php echo e(Vite::asset('resources/scss/index-l.scss')); ?>">
    <link rel="stylesheet" media="screen and (max-width: 1024px)" href="<?php echo e(Vite::asset('resources/scss/index-m.scss')); ?>">
<?php $__env->stopPush(); ?>
<?php $__env->startPush('js'); ?>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/js/includes/index.js']); ?>
<?php $__env->stopPush(); ?>
<?php $__env->startSection('content'); ?>
<div class="content">
    <div class="error_container">
        <div class="error_num">404</div>
        <div class="section_title"><?php echo app('translator')->get('Page not found'); ?></div>
        <div class="standard_text"><?php echo app('translator')->get('Oops! The page you are looking for does not exist. It may have been moved or deleted.'); ?></div>
        <a class="back_home" href="<?php echo e(TypiCMS::homeUrl()); ?>"><?php echo app('translator')->get('BACK TO THE MAIN PAGE'); ?></a>
    </div>
 </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('core::public.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\ddenstom_laravel\resources\views/errors/404.blade.php ENDPATH**/ ?>