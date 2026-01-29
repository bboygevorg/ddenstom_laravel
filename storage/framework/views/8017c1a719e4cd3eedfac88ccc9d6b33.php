<?php $__env->startSection('title', __('Settings')); ?>

<?php $__env->startSection('content'); ?>
    <?php echo BootForm::open()->multipart(); ?>

    <?php echo BootForm::bind($data); ?>


    <div class="header">
        <h1 class="header-title"><?php echo app('translator')->get('Settings'); ?></h1>
        <div class="btn-toolbar header-toolbar">
            <button class="btn btn-sm btn-primary me-2" type="submit"><?php echo e(__('Save')); ?></button>
            <?php if(config('laravel-model-caching.enabled')): ?>
                <a class="btn btn-sm btn-light me-2" href="<?php echo e(route('admin::clear-cache')); ?>">
                    <?php echo e(__('Clear cache')); ?>

                </a>
            <?php endif; ?>
        </div>
    </div>

    <div class="content">
        <div class="row">
            <div class="col-lg-7">
                <label class="form-label"><?php echo e(__('Website title')); ?></label>
                <?php $__currentLoopData = $locales; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lang): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="mb-3">
                        <div class="input-group">
                            <span class="input-group-text"><?php echo e(strtoupper($lang)); ?></span>
                            <input class="form-control" type="text" name="<?php echo e($lang); ?>[website_title]" value="<?php echo e($data->$lang->website_title ?? ''); ?>" />
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                <label class="form-label"><?php echo e(__('Publish website')); ?></label>

                <div class="mb-3">
                    <?php $__currentLoopData = $locales; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lang): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="form-check form-check-inline">
                            <input type="hidden" name="<?php echo e($lang); ?>[status]" value="0" />
                            <input class="form-check-input" type="checkbox" name="<?php echo e($lang); ?>[status]" id="<?php echo e($lang); ?>[status]" value="1" <?php if(isset($data->$lang) and $data->$lang->status): ?> checked <?php endif; ?> />
                            <label class="form-check-label" for="<?php echo e($lang); ?>[status]"><?php echo e(strtoupper($lang)); ?></label>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
                <label class="form-label"><?php echo e(__('Slogan')); ?></label>
                <?php $__currentLoopData = $locales; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lang): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="mb-3">
                        <div class="input-group">
                            <span class="input-group-text"><?php echo e(strtoupper($lang)); ?></span>
                            <input class="form-control" type="text" name="<?php echo e($lang); ?>[website_baseline]" value="<?php echo e($data->$lang->website_baseline ?? ''); ?>" />
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <div class="fieldset-media fieldset-image">
                    <?php echo BootForm::hidden('image'); ?>

                    <?php if(isset($data->image) and $data->image): ?>
                        <div class="fieldset-preview">
                            <img class="img-fluid" src="<?php echo e(Storage::url('settings/' . $data->image)); ?>" alt="">
                            <small class="text-danger delete-attachment" data-table="settings" data-id=""
                                   data-field="image"><?php echo app('translator')->get('Delete'); ?></small>
                        </div>
                    <?php endif; ?>
                    <div class="fieldset-field">
                        <?php echo BootForm::file(__('Logo'), 'image'); ?>

                    </div>
                </div>

                <div class="fieldset-media fieldset-image">
                    <?php echo BootForm::hidden('footer_logo'); ?>

                    <?php if(isset($data->footer_logo) and $data->footer_logo): ?>
                        <div class="fieldset-preview">
                            <img class="img-fluid" src="<?php echo e(Storage::url('settings/' . $data->footer_logo)); ?>" alt="">
                            <small class="text-danger delete-attachment" data-table="settings" data-id=""
                                   data-field="footer_logo"><?php echo app('translator')->get('Delete'); ?></small>
                        </div>
                    <?php endif; ?>
                    <div class="fieldset-field">
                        <?php echo BootForm::file(__('Footer logo'), 'footer_logo'); ?>

                    </div>
                </div>
                <label class="form-label"><?php echo e(__('Working time')); ?></label>
                <?php $__currentLoopData = $locales; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lang): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="mb-3">
                        <div class="input-group">
                            <span class="input-group-text"><?php echo e(strtoupper($lang)); ?></span>
                            <input class="form-control" type="text" name="<?php echo e($lang); ?>[working_time]" value="<?php echo e($data->$lang->working_time ?? ''); ?>" />
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <label class="form-label"><?php echo e(__('Address')); ?></label>
                <?php $__currentLoopData = $locales; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lang): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="mb-3">
                        <div class="input-group">
                            <span class="input-group-text"><?php echo e(strtoupper($lang)); ?></span>
                            <input class="form-control" type="text" name="<?php echo e($lang); ?>[address]" value="<?php echo e($data->$lang->address ?? ''); ?>" />
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php echo BootForm::text(__('Latitute,Longitute'), 'lat_lng'); ?>

                <?php echo BootForm::text(__('Phone number'), 'phone_number'); ?>

                <?php echo BootForm::text(__('Whatsapp phone number'), 'whatsapp_phone_number'); ?>

                <?php echo BootForm::text(__('Email'), 'store_email'); ?>

                <?php echo BootForm::text(__('Privacy policy url'), 'privacy_url'); ?>

                <?php echo BootForm::text(__('Terms of service url'), 'terms_url'); ?>

                <?php echo BootForm::text(__('Clients count'), 'clients_count'); ?>

                <?php echo BootForm::text(__('Doctors count'), 'doctors_count'); ?>

                <?php echo BootForm::textarea(__('Footer short text'), 'footer_short_text')->rows(3); ?>


                <?php echo BootForm::hidden('auth_public')->value(0); ?>

                <?php echo BootForm::checkbox(__('Authenticate to view website'), 'auth_public'); ?>

                <?php echo BootForm::hidden('register')->value(0); ?>

                <?php echo BootForm::checkbox(__('Registration allowed'), 'register'); ?>

            </div>

            <div class="col-lg-5">
                <table class="table table-sm">
                    <tbody>
                        <tr>
                            <th class="text-nowrap">
                                <small><?php echo app('translator')->get('Environment'); ?></small>
                            </th>
                            <td><small><?php echo e(App::environment()); ?></small></td>
                        </tr>
                        <tr>
                            <th class="text-nowrap">
                                <small><?php echo app('translator')->get('System locales'); ?></small>
                            </th>
                            <td>
                                <div class="container-system-locales">
                                    <small>
                                        <?php
                                        try {
                                            system('locale -a');
                                        } catch (Exception $e) {
                                            echo $e->getMessage();
                                        } ?>
                                    </small>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <th class="text-nowrap">
                                <small><?php echo app('translator')->get('Active locale'); ?></small>
                            </th>
                            <td><small><?php echo e(config('app.locale')); ?></small></td>
                        </tr>
                        <tr>
                            <th class="text-nowrap">
                                <small><?php echo app('translator')->get('Cache'); ?></small>
                            </th>
                            <td>
                                <small><?php echo e(config('laravel-model-caching.enabled') ? __('Yes') : __('No')); ?></small>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <?php echo BootForm::close(); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('core::admin.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\ddenstom_laravel\resources\views/vendor/settings/admin/index.blade.php ENDPATH**/ ?>