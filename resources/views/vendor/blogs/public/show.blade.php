@extends('core::public.master')

@section('title', $model->title . ' – ' . __('Blogs') . ' – ' . $websiteTitle)
@section('ogTitle', $model->title)
@section('description', $model->summary)
@section('ogImage', $model->present()->ogImage())
@section('bodyClass', 'body-blogs body-blog-' . $model->id . ' body-page body-page-' . $page->id)

@section('content')
    <article class="blog">
        <header class="blog-header">
            <div class="blog-header-container">
                <div class="blog-header-navigator">
                    @include('core::public._items-navigator', ['module' => 'Blogs', 'model' => $model])
                </div>
                <h1 class="blog-title">{{ $model->title }}</h1>
            </div>
        </header>
        <div class="blog-body">
            @include('blogs::public._json-ld', ['blog' => $model])
            @empty(!$model->summary)
                <p class="blog-summary">{!! nl2br($model->summary) !!}</p>
            @endempty

            @empty(!$model->image)
                <figure class="blog-picture">
                    <img class="blog-picture-image" src="{{ $model->present()->image(2000) }}" width="{{ $model->image->width }}" height="{{ $model->image->height }}" alt="" />
                    @empty(!$model->image->description)
                        <figcaption class="blog-picture-legend">{{ $model->image->description }}</figcaption>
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
