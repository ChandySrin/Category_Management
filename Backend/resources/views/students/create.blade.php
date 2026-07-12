@extends('layout.app')
@section('titel')
    <title>Create Student</title>
@endsection
@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-3"></div>
            <div class="col-md-6">
                <form action="{{ route('students.store') }}" method="POST">
                    @csrf


                    <div class="mb-3">
                        <label for="name" class="form-label">Product Name</label>
                        <input type="text" name="name" class="form-control" id="name">
                    </div>


                    <div class="mb-3">
                        <label for="price" class="form-label">Email</label>
                        <input type="text" name="email" class="form-control" id="email">
                    </div>


                    <div class="mb-3">
                        <label for="qty" class="form-label">Phone</label>
                        <input type="number" name="phone" class="form-control" id="phone">
                    </div>


                    <div class="mb-3">


                    <button type="submit" class="btn btn-primary">Create</button>
                </form>
            </div>
            <div class="col-md-3"></div>
        </div>
    </div>

