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

                <a href="{{ route('products.index') }}" class="btn btn-secondary btn-sm mb-3">All List</a>

                <div class="card shadow-sm rounded-3">
                    <div class="card-header bg-primary text-white">
                        <h6 class="mb-0">Add Product</h6>
                    </div>

                    <div class="card-body">
                        <form action="{{ route('products.update', $product->id) }}" method="POST">
                            <!-- Laravel -->
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label class="form-label">Product Name</label>
                                <input type="text" name="name" class="form-control" placeholder="Enter product name"
                                    value="{{ old('name', $product->name) }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Product Price</label>
                                <input type="number" name="price" class="form-control" placeholder="Enter product price"
                                    value="{{ old('price', $product->price) }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Category</label>

                                <select name="category_id" class="form-select" required>
                                    <option value="">Select Category</option>

                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach

                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Product Quantity</label>
                                <input type="number" name="quantity" class="form-control"
                                    placeholder="Enter product quantity" value="{{ old('quantity', $product->quantity) }}"
                                    required>
                            </div>


                            <div class="mb-3">
                                <label class="form-label">Product Status</label>
                                <select name="status" class="form-select">
                                    <option value="1" {{ old('status', $product->status) == 1 ? 'selected' : '' }}>Active
                                    </option>
                                    <option value="0" {{ old('status', $product->status) == 0 ? 'selected' : '' }}>Inactive
                                    </option>
                                </select>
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