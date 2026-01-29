@extends('core::admin.master')

@section('title', __('New doctor'))

@section('content')
    {!! BootForm::open()->action(route('admin::index-doctors'))->multipart()->role('form') !!}
    @include('doctors::admin._form')
    {!! BootForm::close() !!}
@endsection
