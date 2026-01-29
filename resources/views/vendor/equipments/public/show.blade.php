@extends('core::public.master')

@section('title', $model->title . ' – ' . __('Equipments') . ' – ' . $websiteTitle)
@section('ogTitle', $model->title)
@section('description', $model->summary)
@section('ogImage', $model->present()->ogImage())
@section('bodyClass', 'body-equipments body-equipment-' . $model->id . ' body-page body-page-' . $page->id)

@section('content')
    <article class="equipment">
        <header class="equipment-header">
            <div class="equipment-header-container">
                <div class="equipment-header-navigator">
                    @include('core::public._items-navigator', ['module' => 'Equipments', 'model' => $model])
                </div>
                <h1 class="equipment-title">{{ $model->title }}</h1>
            </div>
        </header>
        <div class="equipment-body">
            @include('equipments::public._json-ld', ['equipment' => $model])
            @empty(!$model->summary)
                <p class="equipment-summary">{!! nl2br($model->summary) !!}</p>
            @endempty

            @empty(!$model->image)
                <figure class="equipment-picture">
                    <img class="equipment-picture-image" src="{{ $model->present()->image(2000) }}" width="{{ $model->image->width }}" height="{{ $model->image->height }}" alt="" />
                    @empty(!$model->image->description)
                        <figcaption class="equipment-picture-legend">{{ $model->image->description }}</figcaption>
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
