<?php if($navbar): ?>
    <nav class="typicms-navbar navbar navbar-expand bg-dark justify-content-between sticky-top" data-bs-theme="dark">
        <div class="container-fluid">
            <?php if(Request::segment(1) === 'admin'): ?>
                <button class="btn btn-dark d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasResponsive" aria-controls="offcanvasResponsive" aria-label="<?php echo e(__('Toggle navigation')); ?>">
                    <span class="navbar-toggler-icon"></span>
                </button>
            <?php endif; ?>

            <a class="typicms-navbar-brand navbar-brand" href="<?php echo e(route('admin::dashboard')); ?>">
                <?php echo e(TypiCMS::title(config('typicms.navbar_locale'))); ?>

            </a>
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <?php if(Request::segment(1) === 'admin'): ?>
                        <?php echo $__env->make('core::admin._navbar-public-link', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                    <?php else: ?>
                        <?php echo $__env->make('core::public._navbar-admin-link', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                    <?php endif; ?>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="true" aria-expanded="false">
                        <span class="bi bi-person-circle me-2"></span>
                        <span class="d-none d-lg-inline">
                            <?php echo e(auth()->user()->first_name . ' ' . auth()->user()->last_name); ?>

                        </span>
                    </a>
                    <div class="dropdown-menu dropdown-user">
                        <div class="dropdown-user-wrapper">
                            <div class="img">
                                <img src="https://www.gravatar.com/avatar/<?php echo e(md5(auth()->user()->email)); ?>?d=mm" class="pull-left" />
                            </div>
                            <div class="info">
                                <div class="mt-1 mb-1"><?php echo e(auth()->user()->email); ?></div>
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('update users')): ?>
                                    <div class="mb-3">
                                        <a href="<?php echo e(route('admin::edit-user', Auth::id())); ?>">
                                            <?php echo e(__('Profile', [], config('typicms.navbar_locale'))); ?>

                                        </a>
                                    </div>
                                <?php endif; ?>

                                <div class="mb-2">
                                    <form action="<?php echo e(route(TypiCMS::mainLocale() . '::logout')); ?>" method="post">
                                        <?php echo e(csrf_field()); ?>

                                        <button class="btn btn-light btn-sm" type="submit">
                                            <?php echo app('translator')->get('Logout', [], config('typicms.navbar_locale')); ?>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </li>
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('read settings')): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo e(route('admin::index-settings')); ?>">
                            <span class="bi bi-gear-fill me-2"></span>
                            <span class="d-none d-lg-inline">
                                <?php echo e(__('Settings', [], config('typicms.navbar_locale'))); ?>

                            </span>
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\ddenstom_laravel\resources\views/vendor/core/_navbar.blade.php ENDPATH**/ ?>