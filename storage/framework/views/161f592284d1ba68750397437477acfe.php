<?php echo $__env->make('pages::public._errorNotif', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php if(session()->has('success')): ?>
    <div class="page_messages">
        <div class="message_block success_message">
            <img src="<?php echo e(asset('img/success.png')); ?>" alt="" title="" width="48" height="48" />
            <span class="message_text"><?php echo e(__($successMessage)); ?></span>
            <span class="message_remove icon_close"><span>
        </div>
    </div>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\ddenstom_laravel\resources\views/vendor/pages/public/_notifications.blade.php ENDPATH**/ ?>