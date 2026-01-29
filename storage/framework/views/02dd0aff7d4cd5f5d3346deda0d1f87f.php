<div class="<?php if(isset($page->module) && $page->module == 'home'): ?> main_section <?php else: ?> info_section <?php endif; ?>">
    <div class="page_container">
            <?php echo $__env->renderWhen($section->slides->count() > 0, 'slides::public._slider', ['items' => $section->slides], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path'])); ?>
    </div>
</div>
<?php /**PATH C:\xampp\htdocs\ddenstom_laravel\resources\views/vendor/pages/public//_section-slides.blade.php ENDPATH**/ ?>