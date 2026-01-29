@extends('core::admin.master')

@section('title', __('New work'))

@section('content')
    {!! BootForm::open()->action(route('admin::index-works'))->multipart()->role('form') !!}
    @include('works::admin._form')
    {!! BootForm::close() !!}
@endsection
