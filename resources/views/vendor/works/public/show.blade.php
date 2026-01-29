@extends('core::public.master')

@section('title', $model->title . ' – ' . __('Works') . ' – ' . $websiteTitle)
@section('ogTitle', $model->title)
@section('description', $model->summary)
@section('ogImage', $model->present()->ogImage())
@section('bodyClass', 'body-works body-work-' . $model->id . ' body-page body-page-' . $page->id)

@section('content')
    <article class="work">
        <header class="work-header">
            <div class="work-header-container">
                <div class="work-header-navigator">
                    @include('core::public._items-navigator', ['module' => 'Works', 'model' => $model])
                </div>
                <h1 class="work-title">{{ $model->title }}</h1>
            </div>
        </header>
        <div class="work-body">
            @include('works::public._json-ld', ['work' => $model])
            @empty(!$model->summary)
                <p class="work-summary">{!! nl2br($model->summary) !!}</p>
            @endempty

            @empty(!$model->image)
                <figure class="work-picture">
                    <img class="work-picture-image" src="{{ $model->present()->image(2000) }}" width="{{ $model->image->width }}" height="{{ $model->image->height }}" alt="" />
                    @empty(!$model->image->description)
                        <figcaption class="work-picture-legend">{{ $model->image->description }}</figcaption>
                    @endempty
                </figure>
            @endempty

            @empty(!$model->body)
                <div class="rich-content">{!! $model->present()->body !!}</div>
            @endempty

            @include('files::public._document-list')
            @include('files::public._image-list')
        </div>
    </article>
@endsection
