<div class="header">
    @include('core::admin._button-back', ['url' => $model->indexUrl(), 'title' => __('Services')])
    @include('core::admin._title', ['default' => __('New service')])
    @component('core::admin._buttons-form', ['model' => $model])
    @endcomponent
</div>

<div class="content">
    @include('core::admin._form-errors')

    <file-manager related-table="{{ $model->getTable() }}" :related-id="{{ $model->id ?? 0 }}"></file-manager>
    <file-field type="image" field="image_id" :init-file="{{ $model->image ?? 'null' }}"></file-field>
    <files-field :init-files="{{ $model->files }}"></files-field> 

    @include('core::form._title-and-slug')
    <div class="mb-3">
        {!! TranslatableBootForm::hidden('status')->value(0) !!}
        {!! TranslatableBootForm::checkbox(__('Published'), 'status') !!}
    </div>
    {!! BootForm::hidden('show_on_home_page')->value(0) !!}
    {!! BootForm::checkbox(__('Show on other pages'), 'show_on_home_page') !!}
    {!! BootForm::hidden('workIds')->id('workIds')->value(json_encode($model->works->pluck('id'))) !!}
    {!! BootForm::hidden('slideIds')->id('slideIds')->value(json_encode($model->slides->pluck('id'))) !!}
    @if (Slides::allForSelect($model->slides) !== '[]')
        <div class="row mb-3 slides_list">
            <label for="type" class="form-label">{{ __('Slides') }}</label>
            <slides-list :selectedimages="{{ Slides::getSelectedSlides($model->slides) }}"
                :images="{{ Slides::allForSelect($model->slides) }}"></slides-list>
        </div>
    @endif
    @if (Works::allForSelect($model->works) !== '[]')
        <div class="row mb-3 works_list">
            <label for="type" class="form-label">{{ __('Works') }}</label>
            <works-list :selectedimages="{{ Works::getSelectedWorks($model->works) }}"
                :images="{{ Works::allForSelect($model->works) }}"></works-list>
        </div>
    @endif
    <div class="row gx-3">
        {!! TranslatableBootForm::textarea(__('Short description'), 'summary')->rows(4) !!}
    </div>

    @can('read service_sections')
        @if ($model->id)
            <item-list url-base="/api/services/{{ $model->id }}/sections"
                fields="id,image_id,service_id,position,status,title" table="service_sections" title="sections"
                include="image" :sub-list="true" :searchable="['title']" :sorting="['position']">
                <template slot="add-button" v-if="$can('create service_sections')">
                    @include('core::admin._button-create', [
                        'url' => route('admin::create-service_section', $model->id),
                        'module' => 'service_sections',
                    ])
                </template>

                <template slot="columns" slot-scope="{ sortArray }">
                    <item-list-column-header name="checkbox"
                        v-if="$can('update service_sections')||$can('delete service_sections')"></item-list-column-header>
                    <item-list-column-header name="edit"
                        v-if="$can('update service_sections')"></item-list-column-header>
                    <item-list-column-header name="status_translated" sortable :sort-array="sortArray"
                        :label="$t('Status')"></item-list-column-header>
                    <item-list-column-header name="position" sortable :sort-array="sortArray"
                        :label="$t('Position')"></item-list-column-header>
                    <item-list-column-header name="image" :label="$t('Image')"></item-list-column-header>
                    <item-list-column-header name="title_translated" sortable :sort-array="sortArray"
                        :label="$t('Title')"></item-list-column-header>
                </template>

                <template slot="table-row" slot-scope="{ model, checkedModels, loading }">
                    <td class="checkbox" v-if="$can('update service_sections')||$can('delete service_sections')">
                        <item-list-checkbox :model="model" :checked-models-prop="checkedModels"
                            :loading="loading"></item-list-checkbox>
                    </td>
                    <td v-if="$can('update service_sections')">
                        <item-list-edit-button
                            :url="'/admin/services/' + model.service_id + '/sections/' + model.id + '/edit'"></item-list-edit-button>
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
            <p class="alert alert-info">{{ __('Save this service first, then add sections.') }}</p>
        @endif
    @endcan
</div>
