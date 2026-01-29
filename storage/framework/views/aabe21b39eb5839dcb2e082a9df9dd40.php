<?php if($errors->any()): ?>
    <div class="page_messages">
        <div class="message_block success_message">
            <img src="<?php echo e(asset('img/error.png')); ?>" alt="" title="" width="48" height="48" />
            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $message): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <span class="message_text"><?php echo e(__($message)); ?></span>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <span class="message_remove icon_close"><span>
        </div>
    </div>
<?php endif; ?>
<?php /**PATH C:\xampp\htdocs\ddenstom_laravel\resources\views/vendor/pages/public/_errorNotif.blade.php ENDPATH**/ ?>