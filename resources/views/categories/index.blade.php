@extends('layouts.app')

@section('content')

    <div class="container py-5">

        <div class="card shadow-sm">

            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Category List</span>

                <a href="{{ route('categories.create') }}" class="btn btn-primary btn-sm">
                    + Add Category
                </a>
            </div>

            <table class="table table-bordered table-hover mb-0">

                <thead class="table-light">
                    <tr>
                        <th width="60">Id</th>
                        <th>Name</th>
                        <th width="150">Action</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach ($categories as $category)
                        <tr>
                            <td>{{ $category->id }}</td>
                            <td>{{ $category->name }}</td>
                            <td>
                                <a href="{{ route('categories.edit', $category->id) }}" class="btn btn-sm btn-warning">Edit</a>

                                <form action="{{ route('categories.destroy', $category->id) }}" method="POST"
                                    class="d-inline-block" onsubmit="return confirm('Are you sure?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>

            </table>

        </div>

    </div>

@endsection