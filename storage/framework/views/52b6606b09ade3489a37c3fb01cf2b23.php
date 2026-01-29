<?php if(
    ($doctors = Doctors::published()->where('show_on_home_page', 1)->order()->get()) and
        $doctors->count() > 0): ?>
    <div class="doctors_section">
        <div class="page_container">
            <h2 class="section_title"><?php echo e($section->title); ?></h2>
            <div class="section_subtitle"><?php echo nl2br($section->sub_title); ?></div>
            <div class="doctors_slider">
                <?php echo $__env->make('doctors::public._list-home', ['items' => $doctors], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </div>
        </div>
    </div>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\ddenstom_laravel\resources\views/vendor/pages/public//_section-doctors.blade.php ENDPATH**/ ?>