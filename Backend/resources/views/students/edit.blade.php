@extends('layout.app')
@section('title')
    <title>Edit Student</title>
@endsection
@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-3"></div>
            <div class="col-md-6">
                <form action="{{ route('students.update', $student->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="name" class="form-label"> Name</label>
                        <input type="text" name="name" class="form-control" id="name"
                            value="{{ old('name', $student->name) }}">
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Price</label>
                        <input type="text" name="email" class="form-control"
                            value="{{ old('email', $student->email) }}">
                    </div>

                    <div class="mb-3">
                        <label for="phone" class="form-label">Phone</label>
                        <input type="text" name="phone" class="form-control"
                            value="{{ old('phone', $student->phone) }}">
                    </div>



                    <button type="submit" class="btn btn-primary">Update Student</button>
                </form>
            </div>
            <div class="col-md-3"></div>
        </div>
    </div>
