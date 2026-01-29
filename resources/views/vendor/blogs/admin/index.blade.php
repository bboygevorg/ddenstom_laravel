@extends('core::admin.master')

@section('title', __('Blogs'))

@section('content')
    <item-list url-base="/api/blogs" fields="id,image_id,status,title" table="blogs" title="blogs" include="image" :searchable="['title']" :sorting="['title_translated']">
        <template slot="add-button" v-if="$can('create blogs')">
            @include('core::admin._button-create', ['module' => 'blogs'])
        </template>

        <template slot="columns" slot-scope="{ sortArray }">
            <item-list-column-header name="checkbox" v-if="$can('update blogs')||$can('delete blogs')"></item-list-column-header>
            <item-list-column-header name="edit" v-if="$can('update blogs')"></item-list-column-header>
            <item-list-column-header name="status_translated" sortable :sort-array="sortArray" :label="$t('Status')"></item-list-column-header>
            <item-list-column-header name="image" :label="$t('Image')"></item-list-column-header>
            <item-list-column-header name="title_translated" sortable :sort-array="sortArray" :label="$t('Title')"></item-list-column-header>
        </template>

        <template slot="table-row" slot-scope="{ model, checkedModels, loading }">
            <td class="checkbox" v-if="$can('update blogs')||$can('delete blogs')">
                <item-list-checkbox :model="model" :checked-models-prop="checkedModels" :loading="loading"></item-list-checkbox>
            </td>
            <td v-if="$can('update blogs')">
                <item-list-edit-button :url="'/admin/blogs/' + model.id + '/edit'"></item-list-edit-button>
            </td>
            <td>
                <item-list-status-button :model="model"></item-list-status-button>
            </td>
            <td><img :src="model.thumb" alt="" height="27" /></td>
            <td v-html="model.title_translated"></td>
        </template>
    </item-list>
@endsection
