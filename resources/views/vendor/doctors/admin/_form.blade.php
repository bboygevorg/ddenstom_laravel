@push('js')
    <script type="module" src="{{ asset('components/ckeditor4/ckeditor.js') }}"></script>
    <script type="module" src="{{ asset('components/ckeditor4/config-full.js') }}"></script>
@endpush

<div class="header">
    @include('core::admin._button-back', ['url' => $model->indexUrl(), 'title' => __('Doctors')])
    @include('core::admin._title', ['default' => __('New doctor')])
    @component('core::admin._buttons-form', ['model' => $model])
    @endcomponent
</div>

<div class="content">
    @include('core::admin._form-errors')

    <file-manager related-table="{{ $model->getTable() }}" :related-id="{{ $model->id ?? 0 }}"></file-manager>
    <file-field type="image" field="image_id" :init-file="{{ $model->image ?? 'null' }}"></file-field>
    <files-field :init-files="{{ $model->files }}"></files-field>
    <div class="mb-3">
        {!! TranslatableBootForm::hidden('status')->value(0) !!}
        {!! TranslatableBootForm::checkbox(__('Published'), 'status') !!}
    </div>
    {!! BootForm::hidden('show_on_home_page')->value(0) !!}
    {!! BootForm::checkbox(__('Show on home page'), 'show_on_home_page') !!}
    
    @include('core::form._title-and-slug')
    <div class="row gx-3">
        <div class="col-md-6">
            {!! TranslatableBootForm::text(__('Sub Title'), 'sub_title') !!}
        </div>
        <div class="col-md-6">
            {!! TranslatableBootForm::text(__('Work Position'), 'work_position') !!}
        </div>
    </div>

    {!! TranslatableBootForm::textarea(__('Education'), 'body')->addClass('ckeditor-full') !!}

    @can('read certificates')
    @if ($model->id)
    <item-list url-base="/api/certificates/{{ $model->id }}" fields="id,image_id,status,title,position,doctor_id" table="certificates" title="certificates" include="image" :searchable="['title']" :sorting="['title_translated']">
        <template slot="add-button" v-if="$can('create certificates')">
            @include('core::admin._button-create', ['module' => 'certificates','url' => route('admin::create-certificate', $model->id)])
        </template>

        <template slot="columns" slot-scope="{ sortArray }">
            <item-list-column-header name="checkbox" v-if="$can('update certificates')||$can('delete certificates')"></item-list-column-header>
            <item-list-column-header name="edit" v-if="$can('update certificates')"></item-list-column-header>
            <item-list-column-header name="status_translated" sortable :sort-array="sortArray" :label="$t('Status')"></item-list-column-header>
            <item-list-column-header name="position" sortable :sort-array="sortArray" :label="$t('Position')"></item-list-column-header>
            <item-list-column-header name="image" :label="$t('Image')"></item-list-column-header>
            <item-list-column-header name="title_translated" sortable :sort-array="sortArray" :label="$t('Title')"></item-list-column-header>
        </template>

        <template slot="table-row" slot-scope="{ model, checkedModels, loading }">
            <td class="checkbox" v-if="$can('update certificates')||$can('delete certificates')">
                <item-list-checkbox :model="model" :checked-models-prop="checkedModels" :loading="loading"></item-list-checkbox>
            </td>
            <td v-if="$can('update certificates')">
                <item-list-edit-button :url="'/admin/certificates/' + model.doctor_id + '/' + model.id + '/edit'"></item-list-edit-button>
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
    @else
        <p class="alert alert-info">{{ __('Save this page first, then add certificates.') }}</p>
    @endif
@endcan
</div>
