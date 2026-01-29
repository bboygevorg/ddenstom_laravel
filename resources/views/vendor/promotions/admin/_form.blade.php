@push('js')
    <script type="module" src="{{ asset('components/ckeditor4/ckeditor.js') }}"></script>
    <script type="module" src="{{ asset('components/ckeditor4/config-full.js') }}"></script>
@endpush

<div class="header">
    @include('core::admin._button-back', ['url' => $model->indexUrl(), 'title' => __('Promotions')])
    @include('core::admin._title', ['default' => __('New promotion')])
    @component('core::admin._buttons-form', ['model' => $model])
    @endcomponent
</div>

<div class="content">
    @include('core::admin._form-errors')

    <file-manager related-table="{{ $model->getTable() }}" :related-id="{{ $model->id ?? 0 }}"></file-manager>
    <file-field type="image" field="image_id" :init-file="{{ $model->image ?? 'null' }}"></file-field>
    <div class="mb-3">
        {!! TranslatableBootForm::hidden('status')->value(0) !!}
        {!! TranslatableBootForm::checkbox(__('Published'), 'status') !!}
    </div>
   
    @include('core::form._title-and-slug')
    <div class="row gx-3">
        {!! TranslatableBootForm::text(__('Sub Title'), 'sub_title') !!}
        
    </div>
    <div class="row gx-3">
        <div class="col-md-6">
            {!! TranslatableBootForm::text(__('Sale Title'), 'sale_title') !!}
        </div>
        <div class="col-md-6">
            {!! TranslatableBootForm::text(__('Short Title'), 'short_title') !!}
        </div>
    </div>
    <div class="row gx-3">
        <div class="col-md-6">
            {!! TranslatableBootForm::textarea(__('Sale Body'), 'sale_body')->addClass('ckeditor-full') !!}
        </div>
        <div class="col-md-6">
            {!! TranslatableBootForm::textarea(__('Body'), 'body')->addClass('ckeditor-full') !!}
        </div>
    </div>
</div>
