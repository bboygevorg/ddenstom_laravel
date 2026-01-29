<?php $__env->startSection('title', __('Dashboard')); ?>

<?php $__env->startSection('content'); ?>
    <div class="header">
        <h1 class="card-title"><?php echo app('translator')->get('Welcome, :name!', ['name' => e(auth()->user()->first_name)]); ?></h1>

        <div class="card-text">
            <?php echo $welcomeMessage; ?>

        </div>
    </div>

    <div class="content">
        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('see history')): ?>
            <history fields="history.id,history.created_at,history.title,history.locale,history.historable_id,history.historable_type,history.action,history.user_id" include="historable" :searchable="['title,historable_type,action,user_name']" :sorting="['-created_at']" <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('clear history')): ?>:clear-button="true"<?php endif; ?>>
                <template slot="columns" slot-scope="{ sortArray }">
                    <item-list-column-header name="created_at" sortable :sort-array="sortArray" :label="$t('Date')"></item-list-column-header>
                    <item-list-column-header name="title" sortable :sort-array="sortArray" :label="$t('Title')"></item-list-column-header>
                    <item-list-column-header name="historable_type" sortable :sort-array="sortArray" :label="$t('Module')"></item-list-column-header>
                    <item-list-column-header name="action" sortable :sort-array="sortArray" :label="$t('Action')"></item-list-column-header>
                    <item-list-column-header name="user_name" sortable :sort-array="sortArray" :label="$t('User')"></item-list-column-header>
                </template>
            </history>
        <?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('core::admin.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\ddenstom_laravel\resources\views/vendor/dashboard/show.blade.php ENDPATH**/ ?>