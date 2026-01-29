<?php if(
    ($services = Services::published()->where('show_on_home_page', 1)->order()->get()) and
        $services->count() > 0): ?>
    <div class="services_section">
        <div class="page_container">
            <h2 class="section_title"><?php echo e($section->title); ?></h2>
            <div class="section_subtitle"><?php echo nl2br($section->sub_title); ?></div>
            <?php echo $__env->make('services::public._list', ['items' => $services,'action'=>true], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        </div>
    </div>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\ddenstom_laravel\resources\views/vendor/pages/public//_section-services.blade.php ENDPATH**/ ?>