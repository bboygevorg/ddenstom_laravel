@extends('core::admin.master')

@section('title', $model->present()->title)

@section('content')
    {!! BootForm::open()->put()->action(route('admin::update-doctor', $model->id))->multipart()->role('form') !!}
    {!! BootForm::bind($model) !!}
    @include('doctors::admin._form')
    {!! BootForm::close() !!}
@endsection
