@push('js')
    <script type="module" src="{{ asset('components/ckeditor4/ckeditor.js') }}"></script>
    <script type="module" src="{{ asset('components/ckeditor4/config-full.js') }}"></script>
@endpush

<div class="header">
    @include('core::admin._button-back', ['url' => $service->editUrl(), 'title' => $service->title])
    @include('core::admin._title', ['default' => __('New service section')])
    @component('core::admin._buttons-form', ['model' => $model])
    @endcomponent
</div>

<div class="content">
    @include('core::admin._form-errors')

    {!! BootForm::hidden('id') !!}
    {!! BootForm::hidden('service_id')->value($service->id) !!}
    {!! BootForm::hidden('doctorIds')->id('doctorIds')->value(json_encode($model->doctors->pluck('id')))!!}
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
            {!! TranslatableBootForm::text(__('Amount'), 'amount') !!}
        </div>
    </div>
    <div class="row gx-3">
        <div class="col-md-6">
            {!! TranslatableBootForm::text(__('Gallery Title'), 'gallery_title') !!}
        </div>
        <div class="col-md-6">
            {!! TranslatableBootForm::text(__('Gallery Sub Title'), 'gallery_sub_title') !!}
        </div>
    </div>
    <div class="row gx-3">
        <div class="col-md-6">
            {!! TranslatableBootForm::text(__('Doctors Block Title'), 'doctor_block_title') !!}
        </div>
        <div class="col-md-6">
            {!! TranslatableBootForm::text(__('Doctors Block Sub Title'), 'doctor_block_sub_title') !!}
        </div>
        @if (Doctors::allForSelect($model->doctors) !== '[]')
            <div class="row mb-3 doctors_list">
                <label for="type" class="form-label">{{ __('Doctors') }}</label>
                <doctors-list :selectedimages="{{ Doctors::getSelectedDoctors($model->doctors) }}"
                    :images="{{ Doctors::allForSelect($model->doctors) }}"></doctors-list>
            </div>
        @endif
    </div>
    <div class="row gx-3">
        <div class="col-md-6">
            {!! TranslatableBootForm::text(__('Price List Block Title'), 'price_block_title') !!}
        </div>
        <div class="col-md-6">
            {!! TranslatableBootForm::text(__('Price List Block Sub Title'), 'price_block_sub_title') !!}
        </div>
    </div>
    <div class="row gx-3">
        {!! TranslatableBootForm::textarea(__('Short description'), 'summary')->rows(4) !!}
    </div>
    {!! TranslatableBootForm::textarea(__('Body'), 'body')->addClass('ckeditor-full') !!}
</div>
