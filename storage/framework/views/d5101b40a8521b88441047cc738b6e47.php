<!DOCTYPE html>
<html lang="<?php echo e(config('app.locale')); ?>">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>" />
    <meta name="api-token" content="<?php echo e(auth()->user()->api_token ?? ''); ?>" />
    <title>[admin] <?php echo $__env->yieldContent('title'); ?> – <?php echo e(config('typicms.' . config('app.locale') . '.website_title')); ?></title>
    <?php echo $__env->yieldPushContent('css'); ?>
    <?php echo app('Illuminate\Foundation\Vite')('resources/scss/admin.scss'); ?>
    <?php echo $__env->make('core::public._favicons', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
</head>

<body class="<?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('see navbar')): ?> has-navbar <?php endif; ?> <?php echo $__env->yieldContent('bodyClass'); ?>">
    <?php if(auth()->guard()->check()): ?>
    <?php if(auth()->user()->isImpersonating()): ?>
        <a class="stop-impersonation-button" href="<?php echo e(route('en::stop-impersonation')); ?>">
            <?php echo app('translator')->get('Stop impersonation'); ?>
        </a>
    <?php endif; ?>
<?php endif; ?>
    <?php echo $__env->make('core::_navbar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <?php $__env->startSection('sidebar'); ?>
        <?php echo $__env->make('core::admin._sidebar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->yieldSection(); ?>

    <div id="app" class="<?php $__env->startSection('mainClass'); ?> main <?php echo $__env->yieldSection(); ?>">
        <?php echo $__env->yieldContent('content'); ?>
    </div>

    <?php echo $__env->make('core::admin._javascript', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <?php echo app('Illuminate\Foundation\Vite')('resources/js/admin.js'); ?>
   
    <?php echo $__env->yieldPushContent('js'); ?>
    <?php if(auth()->guard()->check()): ?>
    <?php if(auth()->user()->isImpersonating()): ?>
        <a class="stop-impersonation-button" href="<?php echo e(route('en::stop-impersonation')); ?>">
            <?php echo app('translator')->get('Stop impersonation'); ?>
        </a>
    <?php endif; ?>
<?php endif; ?>
    <script type="module">
            alertify.logPosition('bottom right');
                <?php if(session('message')): ?>
                alertify.success('<?php echo e(session('message')); ?>');
                <?php endif; ?>
                <?php if(session('success')): ?>
                alertify.success('<?php echo e(session('success')); ?>');
                <?php endif; ?>
                <?php if(session('error')): ?>
                alertify.error('<?php echo e(session('error')); ?>');
                <?php endif; ?>
        </script>
</body>

</html>
<?php /**PATH C:\xampp\htdocs\ddenstom_laravel\resources\views/vendor/core/admin/master.blade.php ENDPATH**/ ?>