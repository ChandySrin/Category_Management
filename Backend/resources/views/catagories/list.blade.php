@extends('layout.app')
@section('title')
    <title>List Categories</title>
@endsection
@section('content')
    <div class="container py-5">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="page-title">📂 Category Management</h2>

            <a href="{{ route('catagories.create') }}" class="btn btn-primary btn-create">
                + Create Category
            </a>
        </div>

        <div class="card">
            <div class="card-body">

                <div class="mb-3">
                    <span class="badge bg-primary badge-count">
                        Total: {{ count($catagories) }} Categories
                    </span>
                </div>

                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th width="80">#</th>
                            <th>Name</th>
                            <th>Description</th>
                            <th width="150">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($catagories as $index => $catagory)
                            <tr>
                                <td>
                                    <span class="badge bg-secondary">
                                        {{ $index + 1 }}
                                    </span>
                                </td>

                                <td>
                                    <strong>{{ $catagory->name }}</strong>
                                </td>

                                <td>
                                    {{ $catagory->description }}
                                </td>

                                <td>
                                    <a href="#" class="btn btn-sm btn-info text-white" data-bs-toggle="modal"
                                        data-bs-target="#catagory{{ $catagory->id }}" title="View">
                                        <span class="material-symbols-outlined">
                                            visibility
                                        </span>
                                    </a>
                                    |
                                    <a href="{{ route('catagories.edit', $catagory->id) }}" class="btn btn-sm btn-warning text-white" title="Edit">
                                        <span class="material-symbols-outlined">
                                            edit
                                        </span>
                                    </a>
                                    |
                                    <a href="javascript:void(0)" class="btn btn-sm btn-danger text-white" data-bs-toggle="modal"
                                        data-bs-target="#deleteCatagory{{ $catagory->id }}" title="Delete">
                                        <span class="material-symbols-outlined">
                                            delete_outline
                                        </span>
                                    </a>

                                    @include('catagories.show')
                                    @include('catagories.delete')
                                </td>
                            </tr>
                        @endforeach
                    </tbody>

                </table>

            </div>
        </div>

    </div>
@endsection

