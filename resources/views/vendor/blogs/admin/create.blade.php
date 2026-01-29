@extends('core::admin.master')

@section('title', __('New blog'))

@section('content')
    {!! BootForm::open()->action(route('admin::index-blogs'))->multipart()->role('form') !!}
    @include('blogs::admin._form')
    {!! BootForm::close() !!}
@endsection
