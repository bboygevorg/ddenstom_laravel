@extends('core::public.master')

@section('title', $model->title . ' – ' . __('Certificates') . ' – ' . $websiteTitle)
@section('ogTitle', $model->title)
@section('description', $model->summary)
@section('ogImage', $model->present()->ogImage())
@section('bodyClass', 'body-certificates body-certificate-' . $model->id . ' body-page body-page-' . $page->id)

@section('content')
    <article class="certificate">
        <header class="certificate-header">
            <div class="certificate-header-container">
                <div class="certificate-header-navigator">
                    @include('core::public._items-navigator', ['module' => 'Certificates', 'model' => $model])
                </div>
                <h1 class="certificate-title">{{ $model->title }}</h1>
            </div>
        </header>
        <div class="certificate-body">
            @include('certificates::public._json-ld', ['certificate' => $model])
            @empty(!$model->summary)
                <p class="certificate-summary">{!! nl2br($model->summary) !!}</p>
            @endempty

            @empty(!$model->image)
                <figure class="certificate-picture">
                    <img class="certificate-picture-image" src="{{ $model->present()->image(2000) }}" width="{{ $model->image->width }}" height="{{ $model->image->height }}" alt="" />
                    @empty(!$model->image->description)
                        <figcaption class="certificate-picture-legend">{{ $model->image->description }}</figcaption>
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
