<a class="btn btn-primary btn-sm header-btn-add me-2 d-flex align-items-center" href="<?php echo e($url ?? route('admin::create-' . Str::singular($module))); ?>">
    <i class="bi bi-plus-circle-fill text-white-50 me-1"></i>
    <?php echo app('translator')->get('Add'); ?>
</a>
<?php /**PATH C:\xampp\htdocs\ddenstom_laravel\resources\views/vendor/core/admin/_button-create.blade.php ENDPATH**/ ?>