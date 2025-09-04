@extends('layout.admin-side')
@section('title', 'Create Subcategory')
@php
    $topCategories = [['id' => 1, 'name' => 'Top Category 1'], ['id' => 2, 'name' => 'Top Category 2']];
    $categories = [['id' => 1, 'name' => 'Category 1'], ['id' => 2, 'name' => 'Category 2']];
@endphp
@section('content')
    <div class="page-header d-print-none">
        <div class="container-xl">
            <div class="row g-2 align-items-center">
                <div class="col">
                    <h2 class="page-title">
                        Create Subcategory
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
                        <div class="card-body">
                            <form action="" method="post" class="row g-3">
                                @csrf
                                <p class="p-0 m-0 h3 text-center">Primary Details</p>
                                <div class="col-md-12">
                                    <div class="row g-3">
                                        <div class="col-md-4 mb-2">
                                            <label class="form-label">Top Category</label>
                                            <select class="form-select" name="top_category_id">
                                                <option value="">Select Top Category</option>
                                                @foreach ($topCategories as $topCategory)
                                                    <option value="{{ $topCategory['id'] }}">
                                                        {{ $topCategory['name'] }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-4 mb-2">
                                            <label class="form-label">Category</label>
                                            <select class="form-select" name="top_category_id">
                                                <option value="">Select Top Category</option>
                                                @foreach ($categories as $category)
                                                    <option value="{{ $topCategory['id'] }}">
                                                        {{ $topCategory['name'] }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-4 mb-2">
                                            <label class="form-label">Name</label>
                                            <input type="text" class="form-control" name="name"
                                                placeholder="Category Name">
                                        </div>
                                        <div class="col-md-4 mb-2">
                                            <label class="form-label">Thumbnail Image</label>
                                            <input type="file" class="form-control" name="thumbnail">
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
