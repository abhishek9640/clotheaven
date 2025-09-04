@extends('layout.admin-side')
@section('title', 'Create Top Category')

@section('content')
    <div class="page-header d-print-none">
        <div class="container-xl">
            <div class="row g-2 align-items-center">
                <div class="col">
                    <h2 class="page-title">
                        Create Top Category
                    </h2>
                </div>
            </div>
        </div>
    </div>
    <div class="page-body">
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
                                                placeholder="Top Category Name">
                                        </div>
                                        <div class="col-md-4 mb-2">
                                            <label class="form-label">Banner Image</label>
                                            <input type="file" class="form-control" name="banner">
                                        </div>
                                        <div class="col-md-4 mb-2">
                                            <label class="form-label">Slug</label>
                                            <input type="text" class="form-control" name="slug"
                                                placeholder="top-category-slug">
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
                                                placeholder="Meta Title">
                                        </div>
                                        <div class="col-md-6 mb-2">
                                            <label class="form-label">Meta Keywords</label>
                                            <input type="text" class="form-control" name="meta_keywords"
                                                placeholder="Meta Keywords">
                                        </div>
                                        <div class="col-md-12 mb-2">
                                            <label class="form-label">Meta Description</label>
                                            <textarea class="form-control" rows="3" name="meta_description" placeholder="Meta Description"></textarea>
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
