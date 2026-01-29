@extends('core::admin.master')

@section('title', __('New equipment'))

@section('content')
    {!! BootForm::open()->action(route('admin::index-equipments'))->multipart()->role('form') !!}
    @include('equipments::admin._form')
    {!! BootForm::close() !!}
@endsection
