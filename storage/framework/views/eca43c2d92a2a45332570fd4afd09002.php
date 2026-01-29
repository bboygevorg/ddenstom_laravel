<?php $__env->startSection('bodyClass', 'body-doctors body-doctors-index body-page body-page-' . $page->id); ?>
<?php $__env->startPush('css'); ?>
    <link rel="stylesheet" href="<?php echo e(Vite::asset('resources/scss/fancybox.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(Vite::asset('resources/scss/swiper.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(Vite::asset('resources/scss/index.scss')); ?>">
    <link rel="stylesheet" media="screen and (min-width: 1025px)" href="<?php echo e(Vite::asset('resources/scss/index-l.scss')); ?>">
    <link rel="stylesheet" media="screen and (max-width: 1024px)" href="<?php echo e(Vite::asset('resources/scss/index-m.scss')); ?>">
<?php $__env->stopPush(); ?>
<?php $__env->startPush('js'); ?>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/js/fancybox.js', 'resources/js/includes/swiper.js', 'resources/js/includes/index.js']); ?>
<?php $__env->stopPush(); ?>
<?php $__env->startSection('page'); ?>
    <div class="content">
        <div class="doctors_section">
            <div class="page_container">
                <h1 class="section_title"><?php echo e($page->title); ?></h1>
                <div class="section_subtitle"><?php echo e($page->sub_title); ?></div>
                <?php echo $__env->renderWhen($models->count() > 0, 'doctors::public._list', ['items' => $models], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path'])); ?>
            </div>
        </div>
        <?php if($page->publishedSections->count() > 0): ?>
            <?php $__currentLoopData = $page->publishedSections; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $section): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php echo $__env->make('pages::' . config('typicms.template_dir', 'public') . '._section-' . ($section->template ?? 'default'), \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('pages::public.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\ddenstom_laravel\resources\views/vendor/doctors/public/index.blade.php ENDPATH**/ ?>