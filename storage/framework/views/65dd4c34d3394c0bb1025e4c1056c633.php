<?php if(
    ($partners = Partners::published()->order()->get()) and
        $partners->count() > 0): ?>
    <div class="partners_section">
        <div class="page_container">
            <h2 class="section_title"><?php echo e($section->title); ?></h2>
            <div class="section_subtitle"><?php echo nl2br($section->sub_title); ?></div>
            <div class="partners_slider">
                <?php echo $__env->make('partners::public._list', ['items' => $partners], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </div>
        </div>
    </div>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\ddenstom_laravel\resources\views/vendor/pages/public//_section-partners.blade.php ENDPATH**/ ?>