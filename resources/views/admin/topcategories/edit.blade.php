@extends('layout.admin-side')
@section('title', 'Edit Top Category')

@section('content')
    <div class="page-header d-print-none">
        <div class="container-xl">
            <div class="row g-2 align-items-center">
                <div class="col">
                    <h2 class="page-title">
                        Edit Top Category
                    </h2>
                </div>
            </div>
        </div>
    </div>
    <div class="page-body">
        {{ $category }}
        <div class="container-xl">
            <div class="row row-cards">
                <div class="col-12">
                    <div class="card">
                        @include('partials.alerts')
                        <div class="card-body">
                            <form action="{{ route('top-categories.store') }}" method="post" class="row g-3"
                                enctype="multipart/form-data">
                                @csrf
                                <p class="p-0 m-0 h3 text-center">Primary Details</p>
                                <div class="col-md-12">
                                    <div class="row g-3">
                                        <div class="col-md-4 mb-2">
                                            <label class="form-label">Name</label>
                                            <input type="text" class="form-control" name="name"
                                                value="{{ $category->name }}">
                                        </div>
                                        <div class="col-md-4 mb-2">
                                            <label class="form-label">Banner Image</label>
                                            <input type="file" class="form-control" name="banner">
                                        </div>
                                        <div class="col-md-4 mb-2">
                                            <label class="form-label">Slug</label>
                                            <input type="text" class="form-control" name="slug"
                                                value="{{ $category->slug }}">
                                        </div>
                                    </div>
                                </div>
                                <hr>
                                <p class="p-0 m-0 h3 text-center">SEO Details</p>
                                <div class="col-md-12">
                                    <div class="row g-3">
                                        <div class="col-md-6 mb-2">
                                            <label class="form-label">Meta Title</label>
                                            <input type="text" class="form-control" name="meta_title"
                                                value="{{ $category->meta_title }}">
                                        </div>
                                        <div class="col-md-6 mb-2">
                                            <label class="form-label">Meta Keywords</label>
                                            <input type="text" class="form-control" name="meta_keywords"
                                                value="{{ $category->meta_keywords }}">
                                        </div>
                                        <div class="col-md-12 mb-2">
                                            <label class="form-label">Meta Description</label>
                                            <textarea class="form-control" rows="3" name="meta_description">{{ $category->meta_description }}</textarea>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12 text-end">
                                    <button type="submit" class="btn btn-primary">Save</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
