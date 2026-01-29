@extends('core::admin.master')

@section('title', __('New service section'))

@section('content')
    {!! BootForm::open()->action(route('admin::store-service_section', $service->id))->multipart()->role('form') !!}
    @include('services::admin._form-section')
    {!! BootForm::close() !!}
@endsection
