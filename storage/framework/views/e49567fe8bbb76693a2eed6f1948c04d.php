<?php $__env->startSection('title', __('Login')); ?>
<?php $__env->startSection('bodyClass', 'auth-background'); ?>
<?php $__env->startSection('page-header', ''); ?>
<?php $__env->startSection('sidebar', ''); ?>
<?php $__env->startSection('mainClass', ''); ?>

<?php $__env->startSection('content'); ?>
    <div id="login" class="container-login auth auth-sm">
        <?php echo $__env->make('users::_auth-header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

        <?php echo BootForm::open()->addClass('auth-form'); ?>


        <h1 class="auth-title"><?php echo e(__('Login')); ?></h1>

        <?php echo $__env->make('users::_status', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

        <?php echo BootForm::email(__('Email'), 'email')->addClass('form-control-lg')->autofocus(true)->required()->autocomplete('username'); ?>

        <?php echo BootForm::password(__('Password'), 'password')->addClass('form-control-lg')->required()->autocomplete('current-password'); ?>


        <div class="mb-3">
            <?php echo BootForm::checkbox(__('Remember Me'), 'remember'); ?>

        </div>

        <div class="mb-3 d-grid">
            <?php echo BootForm::submit(__('Login'), 'btn-primary')->addClass('btn-lg'); ?>

        </div>

        <a class="form-text mt-0 d-block" href="<?php echo e(route(app()->getLocale() . '::password.request')); ?>">
            <?php echo e(__('Forgot Your Password?')); ?>

        </a>

        <?php echo BootForm::close(); ?>


        <?php if(config('typicms.register')): ?>
            <p class="alert alert-warning alert-not-a-member">
                <?php echo app('translator')->get('Not a member?'); ?>
                <a class="alert-link" href="<?php echo e(route(app()->getLocale() . '::register')); ?>">
                    <?php echo app('translator')->get('Become a member'); ?>
                </a>
                <?php echo app('translator')->get('and get access to all the content of our website.'); ?>
            </p>
        <?php endif; ?>

        <p class="auth-back-to-website">
            <a class="auth-back-to-website-link" href="<?php echo e(TypiCMS::homeUrl()); ?>">
                <i class="bi bi-arrow-left me-1"></i>
                <?php echo e(__('Back to the website')); ?>

            </a>
        </p>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('core::admin.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\ddenstom_laravel\resources\views/vendor/users/login.blade.php ENDPATH**/ ?>