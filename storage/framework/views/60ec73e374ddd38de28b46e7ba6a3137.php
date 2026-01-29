<?php if($section->works->count() > 0): ?>
    <div class="property_section">
        <div class="page_container">
            <h2 class="section_title"><?php echo e($section->title); ?></h2>
            <div class="section_subtitle"><?php echo nl2br($section->sub_title); ?></div>
            <div class="equipments_slider">
                <?php echo $__env->renderWhen($section->works->count() > 0, 'works::public._list', ['items' => $section->works], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path'])); ?>
            </div>
        </div>
<?php endif; ?><?php /**PATH C:\xampp\htdocs\ddenstom_laravel\resources\views/vendor/pages/public//_section-proud_of.blade.php ENDPATH**/ ?>