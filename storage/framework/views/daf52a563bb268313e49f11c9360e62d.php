<?php $__env->startSection('title', $page->present()->metaTitle() . ' – ' . $websiteTitle); ?>
<?php $__env->startSection('ogTitle', $page->present()->metaTitle()); ?>
<?php $__env->startSection('description', $page->meta_description); ?>
<?php $__env->startSection('keywords', $page->meta_keywords); ?>
<?php $__env->startSection('ogImage', $page->present()->ogImage()); ?>

<?php $__env->startSection('bodyClass', 'body-page body-page-' . $page->id); ?>

<?php $__env->startSection('content'); ?>

<?php $__env->startSection('page-header'); ?>
  
<?php echo $__env->yieldSection(); ?>

<?php echo $__env->yieldContent('page'); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('core::public.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\ddenstom_laravel\resources\views/vendor/pages/public/master.blade.php ENDPATH**/ ?>