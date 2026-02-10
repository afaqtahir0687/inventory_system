@extends('layouts.app')

@section('content')

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-5">


                @if (session()->has('success'))
                    <div class="alert alert-dismissable alert-success">
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                        <strong>
                            {!! session()->get('success') !!}
                        </strong>
                    </div>
                @endif

                <a href="{{ route('categories.index') }}" class="btn btn-secondary btn-sm mb-3">All List</a>

                <div class="card shadow-sm rounded-3">
                    <div class="card-header bg-primary text-white">
                        <h6 class="mb-0">Add Category</h6>
                    </div>

                    <div class="card-body">
                        <form action="{{ route('categories.update', $category->id) }}" method="POST">
                            <!-- Laravel -->
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label class="form-label">Category Name</label>
                                <input type="text" name="name" class="form-control" placeholder="Enter category name"
                                    value="{{ $category->name }}" required>
                            </div>

                            <div class="d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary">Save</button>
                            </div>
                        </form>
                    </div>

                </div>

            </div>
        </div>
    </div>

@endsection