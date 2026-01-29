@extends('core::admin.master')

@section('title', __('New certificate'))

@section('content')
    {!! BootForm::open()->action(route('admin::store-certificate', $doctor->id))->multipart()->role('form') !!}
    @include('certificates::admin._form')
    {!! BootForm::close() !!}
@endsection
