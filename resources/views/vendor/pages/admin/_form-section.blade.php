@push('js')
    <script type="module" src="{{ asset('components/ckeditor4/ckeditor.js') }}"></script>
    <script type="module" src="{{ asset('components/ckeditor4/config-full.js') }}"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var templateDropdown = document.getElementById('template');
            var worksList = document.querySelector('.works_list');
            var slides_list = document.querySelector('.slides_list');


            function toggleWorksList() {
            var selectedTemplate = templateDropdown.value;

            if (selectedTemplate === 'proud_of') {
                worksList.style.display = 'block'; 
            } else {
                worksList.style.display = 'none'; 
            }
            if (selectedTemplate === 'slides') {
                slides_list.style.display = 'block'; 
            } else {
                slides_list.style.display = 'none'; 
            }
        }

        toggleWorksList();
        templateDropdown.addEventListener('change', toggleWorksList);
        });
    </script>
@endpush

<div class="header">
    @include('core::admin._button-back', ['url' => $page->editUrl(), 'title' => $page->title])
    @include('core::admin._title', ['default' => __('New page section')])
    @component('core::admin._buttons-form', ['model' => $model])
    @endcomponent
</div>

<div class="content">
    @include('core::admin._form-errors')

    {!! BootForm::hidden('id') !!}
    {!! BootForm::hidden('page_id')->value($page->id) !!}
    {!! BootForm::hidden('workIds')->id('workIds')->value(json_encode($model->works->pluck('id'))) !!}
    {!! BootForm::hidden('slideIds')->id('slideIds')->value(json_encode($model->slides->pluck('id'))) !!}
    <file-manager related-table="{{ $model->getTable() }}" :related-id="{{ $model->id ?? 0 }}"></file-manager>
    <file-field type="image" field="image_id" :init-file="{{ $model->image ?? 'null' }}"></file-field>
    <files-field :init-files="{{ $model->files }}"></files-field>

    <div class="mb-3">
        {!! TranslatableBootForm::hidden('status')->value(0) !!}
        {!! TranslatableBootForm::checkbox(__('Published'), 'status') !!}
    </div>

    @include('core::form._title-and-slug')
    <div class="row gx-3">
        <div class="col-md-6">
            {!! TranslatableBootForm::text(__('Sub Title'), 'sub_title') !!}
        </div>
        <div class="col-md-6">
            {!! BootForm::select(__('Template'), 'template', TypiCMS::pageSectionTemplates()) !!}
        </div>
    </div>
    @if (Works::allForSelect($model->works) !== '[]')
        <div class="row mb-3 works_list" style="display: none;">
            <label for="type" class="form-label">{{ __('Works') }}</label>
            <works-list :selectedimages="{{ Works::getSelectedWorks($model->works) }}"
                :images="{{ Works::allForSelect($model->works) }}"></works-list>
        </div>
    @endif
    @if (Slides::allForSelect($model->slides) !== '[]')
    <div class="row mb-3 slides_list" style="display: none;">
        <label for="type" class="form-label">{{ __('Slides') }}</label>
        <slides-list :selectedimages="{{ Slides::getSelectedSlides($model->slides) }}"
            :images="{{ Slides::allForSelect($model->slides) }}"></slides-list>
    </div>
@endif
    <div class="row gx-3">
        {!! TranslatableBootForm::textarea(__('Short description'), 'summary')->rows(4) !!}
    </div>



    {!! TranslatableBootForm::textarea(__('Body'), 'body')->addClass('ckeditor-full') !!}
</div>
