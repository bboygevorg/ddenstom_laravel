<?php if(TypiCMS::getPageLinkedToModule('contacts')): ?>
    <div class="contact_form">
        <div class="page_container">
            <h2 class="section_title"><?php echo app('translator')->get('Contact us title'); ?></h2>
            <div class="section_subtitle"><?php echo app('translator')->get('Contact us sub title'); ?></div>
            <?php echo $__env->make('contacts::_fields-front', ['model' => $model], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        </div>
    </div>
    <?php $__env->startPush('notification'); ?>
        <?php echo $__env->make('pages::public._notifications', ['successMessage' => 'Your message has been sent'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php $__env->stopPush(); ?>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\ddenstom_laravel\resources\views/vendor/contacts/public/_contact-us-block.blade.php ENDPATH**/ ?>