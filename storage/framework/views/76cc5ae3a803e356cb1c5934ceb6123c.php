<?php $__env->startSection('title', __('Promotions')); ?>

<?php $__env->startSection('content'); ?>
    <item-list url-base="/api/promotions" fields="id,image_id,status,title,position" table="promotions" title="promotions" include="image" :searchable="['title']" :sorting="['title_translated']">
        <template slot="add-button" v-if="$can('create promotions')">
            <?php echo $__env->make('core::admin._button-create', ['module' => 'promotions'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        </template>

        <template slot="columns" slot-scope="{ sortArray }">
            <item-list-column-header name="checkbox" v-if="$can('update promotions')||$can('delete promotions')"></item-list-column-header>
            <item-list-column-header name="edit" v-if="$can('update promotions')"></item-list-column-header>
            <item-list-column-header name="status_translated" sortable :sort-array="sortArray" :label="$t('Status')"></item-list-column-header>
            <item-list-column-header name="position" sortable :sort-array="sortArray" :label="$t('Position')"></item-list-column-header>
            <item-list-column-header name="image" :label="$t('Image')"></item-list-column-header>
            <item-list-column-header name="title_translated" sortable :sort-array="sortArray" :label="$t('Title')"></item-list-column-header>
        </template>

        <template slot="table-row" slot-scope="{ model, checkedModels, loading }">
            <td class="checkbox" v-if="$can('update promotions')||$can('delete promotions')">
                <item-list-checkbox :model="model" :checked-models-prop="checkedModels" :loading="loading"></item-list-checkbox>
            </td>
            <td v-if="$can('update promotions')">
                <item-list-edit-button :url="'/admin/promotions/' + model.id + '/edit'"></item-list-edit-button>
            </td>
            <td>
                <item-list-status-button :model="model"></item-list-status-button>
            </td>
            <td>
                <item-list-position-input :model="model"></item-list-position-input>
            </td>
            <td><img :src="model.thumb" alt="" height="27" /></td>
            <td v-html="model.title_translated"></td>
        </template>
    </item-list>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('core::admin.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\ddenstom_laravel\resources\views/vendor/promotions/admin/index.blade.php ENDPATH**/ ?>