@extends('layout.app')
@section('titel')
    <title>List Categories</title>
@endsection
@section('content')

@endsection
<body>

    <div class="container py-5">

            <a href="{{ route('products.create') }}" class="btn btn-primary btn-create">
                + Create Category
            </a>

        <div class="card">
            <div class="card-body">


                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th width="80">#</th>
                            <th>Name</th>
                            <th>Price</th>
                            <th width="150">Qutity</th>
                            <th>Category_id</th>
                            <th width="150">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($products as $index => $product)
                            <tr>
                                <td>
                                    <span class="badge bg-secondary">
                                        {{ $index + 1 }}
                                    </span>
                                </td>

                                <td>
                                    <strong>{{ $product->name }}</strong>
                                </td>

                                <td>
                                    {{ $product->price }}
                                </td>
                                <td>
                                    {{ $product->qty }}
                                </td>
                                <td>
                                    {{ $product->category?->name ?? $product->category_id }}
                                </td>
                                <td>
                                     <a href="{{ route('products.edit', $product->id) }}" class="btn btn-sm btn-warning text-white" title="Edit">
                                        <span class="material-symbols-outlined">
                                            edit
                                        </span>
                                    </a>
                                    <a href="javascript:void(0)" class="btn btn-sm btn-danger text-white" data-bs-toggle="modal"
                                        data-bs-target="#deleteproduct{{ $product->id }}" title="Delete">
                                        <span class="material-symbols-outlined">
                                            delete_outline
                                        </span>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>

                </table>

            </div>
        </div>

    </div>


