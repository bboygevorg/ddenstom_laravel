@extends('core::public.master')

@section('title', $page->present()->metaTitle() . ' – ' . $websiteTitle)
@section('ogTitle', $page->present()->metaTitle())
@section('description', $page->meta_description)
@section('keywords', $page->meta_keywords)
@section('ogImage', $page->present()->ogImage())

@section('bodyClass', 'body-page body-page-' . $page->id)

@section('content')

@section('page-header')
  
@show

@yield('page')
@endsection
