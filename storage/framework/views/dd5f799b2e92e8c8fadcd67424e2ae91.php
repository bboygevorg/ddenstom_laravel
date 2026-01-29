<!DOCTYPE html>
<html lang="<?php echo e(config('app.locale')); ?>">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0, viewport-fit=cover" />
    <title><?php echo $__env->yieldContent('title'); ?></title>
    <meta name="description" content="<?php echo $__env->yieldContent('description'); ?>" />
    <meta name="keywords" content="<?php echo $__env->yieldContent('keywords'); ?>" />

    <meta property="og:site_name" content="<?php echo e($websiteTitle); ?>" />
    <meta property="og:title" content="<?php echo $__env->yieldContent('ogTitle'); ?>" />
    <meta property="og:description" content="<?php echo $__env->yieldContent('description'); ?>" />
    <meta property="og:type" content="website" />
    <meta property="og:url" content="<?php echo e(URL::full()); ?>" />
    <meta property="og:image" content="<?php echo $__env->yieldContent('ogImage'); ?>" />
    <meta name="twitter:card" content="summary_large_image" />

    <?php echo $__env->make('core::public._favicons', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->yieldPushContent('css'); ?>
</head>

<body class="body-<?php echo e($lang); ?> <?php echo $__env->yieldContent('bodyClass'); ?> <?php if($navbar): ?> has-navbar <?php endif; ?>"
    id="top">


    <?php $__env->startSection('site-header'); ?>
        <?php echo $__env->make('core::public._site_header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->yieldSection(); ?>

    <?php echo $__env->yieldContent('content'); ?>

    <?php if(!View::hasSection('showfutter')): ?>
        <?php $__env->startSection('site-footer'); ?>
            <?php echo $__env->make('core::public._site_footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php echo $__env->yieldSection(); ?>
    <?php endif; ?>

    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('see unpublished items')): ?>
        <?php if(request('preview')): ?>
            <script src="<?php echo e(asset('js/previewmode.js')); ?>"></script>
        <?php endif; ?>
    <?php endif; ?>

    <?php echo $__env->yieldPushContent('js'); ?>
    <?php echo $__env->yieldPushContent('template'); ?>
    <?php echo $__env->yieldPushContent('notification'); ?>
    
<?php echo GoogleReCaptchaV3::init(); ?>

</body>

</html>
<?php /**PATH C:\xampp\htdocs\ddenstom_laravel\resources\views/vendor/core/public/master.blade.php ENDPATH**/ ?>