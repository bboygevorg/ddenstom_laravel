<?php
    if (isset($model) and $model->id) {
        $url = TypiCMS::isLocaleEnabled($locale) ? url($model->uri($locale)) : url($model->uri());
    } elseif (($module = Request::segment(2)) and Route::has($locale . '::index-' . $module)) {
        $url = route($locale . '::index-' . $module);
    } else {
        $url = url('/');
    }
?>

<a class="nav-link" href="<?php echo e($url); ?>">
    <span class="bi bi-eye-fill me-2"></span>
    <span class="d-none d-lg-inline"><?php echo e(__('View website', [], config('typicms.navbar_locale'))); ?></span>
</a>
<?php /**PATH C:\xampp\htdocs\ddenstom_laravel\resources\views/vendor/core/admin/_navbar-public-link.blade.php ENDPATH**/ ?>