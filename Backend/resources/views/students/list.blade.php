@extends('layout.app')
@section('titel')
    <title>List Categories</title>
@endsection
@section('content')

@endsection
<body>

    <div class="container py-5">

            <a href="{{ route('students.create') }}" class="btn btn-primary btn-create">
                + Create Category
            </a>

        <div class="card">
            <div class="card-body">


                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th width="80">#</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>

                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($student as $index => $students)
                            <tr>
                                <td>
                                    <span class="badge bg-secondary">
                                        {{ $index + 1 }}
                                    </span>
                                </td>

                                <td>
                                    <strong>{{ $students->name }}</strong>
                                </td>

                                <td>
                                    {{ $students->email }}
                                </td>
                                <td>
                                    {{ $students->phone }}
                                </td>

                                     {{-- <a href="{{ route('students.edit', $student->id) }}" class="btn btn-sm btn-warning text-white" title="Edit">
                                        <span class="material-symbols-outlined">
                                            edit
                                        </span>
                                    </a> --}}
                                    <a href="javascript:void(0)" class="btn btn-sm btn-danger text-white" data-bs-toggle="modal"
                                        data-bs-target="#deleteproduct{{ $student->id }}" title="Delete">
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


