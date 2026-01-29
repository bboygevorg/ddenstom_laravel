@extends('core::admin.master')

@section('title', __('New promotion'))

@section('content')
    {!! BootForm::open()->action(route('admin::index-promotions'))->multipart()->role('form') !!}
    @include('promotions::admin._form')
    {!! BootForm::close() !!}
@endsection
