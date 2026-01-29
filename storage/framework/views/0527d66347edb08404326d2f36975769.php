<?php $__env->startSection('title', $model->title . ' – ' . __('Services') . ' – ' . $websiteTitle); ?>
<?php $__env->startSection('ogTitle', $model->title); ?>
<?php $__env->startSection('description', $model->summary); ?>
<?php $__env->startSection('ogImage', $model->present()->ogImage()); ?>
<?php $__env->startSection('bodyClass', 'body-services body-service-' . $model->id . ' body-page body-page-' . $page->id); ?>
<?php $__env->startPush('css'); ?>
<link rel="stylesheet" href="<?php echo e(Vite::asset('resources/scss/fancybox.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(Vite::asset('resources/scss/swiper.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(Vite::asset('resources/scss/index.scss')); ?>">
    <link rel="stylesheet" media="screen and (min-width: 1025px)" href="<?php echo e(Vite::asset('resources/scss/index-l.scss')); ?>">
    <link rel="stylesheet" media="screen and (max-width: 1024px)" href="<?php echo e(Vite::asset('resources/scss/index-m.scss')); ?>">
<?php $__env->stopPush(); ?>
<?php $__env->startPush('js'); ?>
<script src="<?php echo e(asset('js/masonry.pkgd.min.js')); ?>"></script>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/js/fancybox.js','resources/js/includes/swiper.js', 'resources/js/includes/index.js']); ?>
<?php $__env->stopPush(); ?>
<?php $__env->startSection('content'); ?>
    <div class="content">
        <?php echo $__env->make('core::public._breadcrumbs', ['page' => $page,'model'=>$model], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <div class="sub_services">
            <div class="page_container">
                <h1 class="section_title"><?php echo e($model->title); ?></h1>
                <div class="description_block"><?php echo nl2br($model->summary); ?></div>
                <?php if($model->menulinks): ?>
                    <?php if($menulinks = Menus::getServiceMenu($model->menulinks->id)): ?>
                        <?php if($menulinks->count() > 0): ?>
                            <ul class="services_list">
                                <?php $__currentLoopData = $menulinks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $menulink): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php echo $__env->make('menus::public._item', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        <?php endif; ?>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>

        <?php echo $__env->make('pages::public._section-slides',['section'=>$model], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php echo $__env->make('pages::public._section-proud_of',['section'=>$model], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php echo $__env->make('contacts::public._contact-us-block',['model'=>$model], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('core::public.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\ddenstom_laravel\resources\views/vendor/services/public/show.blade.php ENDPATH**/ ?>