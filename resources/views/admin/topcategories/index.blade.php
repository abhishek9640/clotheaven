@extends('layout.admin-side')
@section('title', 'All Top Categories')
@section('content')
    <div class="page-header d-print-none">
        <div class="container-xl">
            <div class="row g-2 align-items-center">
                <div class="col">
                    <div class="page-pretitle">
                        Overview
                    </div>
                    <h2 class="page-title">
                        Top Categories
                    </h2>
                </div>
                <div class="col-auto ms-auto d-print-none">
                    <div class="btn-list">
                        <a href="{{ route('top-categories.create') }}" class="btn btn-primary d-none d-sm-inline-block">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path d="M12 5l0 14" />
                                <path d="M5 12l14 0" />
                            </svg>
                            Create new top categories
                        </a>
                        <a href="{{ route('top-categories.create') }}" class="btn btn-primary d-sm-none btn-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path d="M12 5l0 14" />
                                <path d="M5 12l14 0" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="page-body">
        <div class="container-xl">
            <div class="row row-deck row-cards">
                <div class="col-lg-12">
                    <div class="card">
                        @include('partials.alerts')
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-vcenter card-table" id="datatable">
                                    <thead>
                                        <tr>
                                            <th>Id</th>
                                            <th>Top Category Name</th>
                                            <th>Image</th>
                                            <th>Status</th>
                                            <th>Created At</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if ($categories && count($categories))
                                            @foreach ($categories as $top)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>{{ $top->name }}</td>
                                                    <td>
                                                        <img src="{{ asset($top->banner) }}" alt="{{ $top->name }}"
                                                            height="50">
                                                    </td>
                                                    <td>
                                                        <span class="badge badge-{{ $top->status ? 'success' : 'danger' }}">
                                                            {{ $top->status ? 'Active' : 'Inactive' }}
                                                        </span>
                                                    </td>
                                                    <td>{{ date('d M, Y', strtotime($top->created_at)) }}</td>
                                                    <td class="gap-3">
                                                        <a href="{{ route('top-categories.edit', $top->id) }}"
                                                            class="p-2 btn btn-sm btn-info">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="35"
                                                                height="35" viewBox="0 0 24 24" fill="none"
                                                                stroke="currentColor" stroke-width="2"
                                                                stroke-linecap="round" stroke-linejoin="round"
                                                                class="icon icon-tabler icons-tabler-outline icon-tabler-edit-circle">
                                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                                <path
                                                                    d="M12 15l8.385 -8.415a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3z" />
                                                                <path d="M16 5l3 3" />
                                                                <path d="M9 7.07a7 7 0 0 0 1 13.93a7 7 0 0 0 6.929 -6" />
                                                            </svg>
                                                        </a>
                                                        <a href="{{ route('top-categories.destroy', $top->id) }}"
                                                            class="p-2 btn btn-sm btn-danger">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="35"
                                                                height="35" viewBox="0 0 24 24" fill="none"
                                                                stroke="currentColor" stroke-width="2"
                                                                stroke-linecap="round" stroke-linejoin="round"
                                                                class="icon icon-tabler icons-tabler-outline icon-tabler-trash">
                                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                                <path d="M4 7l16 0" />
                                                                <path d="M10 11l0 6" />
                                                                <path d="M14 11l0 6" />
                                                                <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" />
                                                                <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" />
                                                            </svg>
                                                        </a>
                                                        <a href="{{ route('top-categories.show', $top->id) }}"
                                                            class="p-2 btn btn-sm btn-primary">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="35"
                                                                height="35" viewBox="0 0 24 24" fill="none"
                                                                stroke="currentColor" stroke-width="2"
                                                                stroke-linecap="round" stroke-linejoin="round"
                                                                class="icon icon-tabler icons-tabler-outline icon-tabler-eye">
                                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                                <path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" />
                                                                <path
                                                                    d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6" />
                                                            </svg>
                                                        </a>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            applyDataTable('#datatable');
        })
    </script>
@endpush
