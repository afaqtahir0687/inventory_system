@extends('layouts.app')

@section('content')

    <div class="container py-5">

        <div class="card shadow-sm">

            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Product List</span>

                <a href="{{ route('products.create') }}" class="btn btn-primary btn-sm">
                    + Add Product
                </a>
            </div>

            <table class="table table-bordered table-hover mb-0">

                <thead class="table-light">
                    <tr>
                        <th width="60">Id</th>
                        <th>Name</th>
                        <th>Category Name</th>
                        <th>Quantity</th>
                        <th>Price</th>
                        <th>Status</th>
                        <th width="150">Action</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach ($products as $product)
                        <tr>
                            <td>{{ $product->id }}</td>
                            <td>{{ $product->name }}</td>
                            <td>{{ $product->category->name ?? 'No Category' }}</td>
                            <td>{{ $product->quantity }}</td>
                            <td>{{ $product->price }}</td>
                            <td>{{ $product->status ? 'Active' : 'Inactive' }}</td>
                            <td>
                                <a href="{{ route('products.edit', $product->id) }}" class="btn btn-sm btn-warning">Edit</a>

                                <form action="{{ route('products.destroy', $product->id) }}" method="POST"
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