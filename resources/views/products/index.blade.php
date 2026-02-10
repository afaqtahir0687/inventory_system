@extends('layouts.app')

@section('content')
    <div class="py-4">
        <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold text-primary">
                    <i class="fas fa-cube me-2"></i>Product List
                </h5>
                <a href="{{ route('products.create') }}" class="btn btn-primary btn-sm rounded-pill px-3 shadow-sm">
                    <i class="fas fa-plus me-1"></i> Add Product
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light text-muted small text-uppercase">
                        <tr>
                            <th class="ps-4">Id</th>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Qty</th>
                            <th>Price</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($products as $product)
                            <tr>
                                <td class="ps-4 fw-medium text-muted">#{{ $product->id }}</td>
                                <td class="fw-semibold text-dark">{{ $product->name }}</td>
                                <td>
                                    <span class="badge bg-light text-primary border border-primary-subtle rounded-pill px-3">
                                        {{ $product->category->name ?? 'None' }}
                                    </span>
                                </td>
                                <td><span class="fw-bold">{{ $product->quantity }}</span></td>
                                <td><span class="text-success fw-bold">${{ number_format($product->price, 2) }}</span></td>
                                <td>
                                    @if($product->status)
                                        <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3">Active</span>
                                    @else
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-3">Inactive</span>
                                    @endif
                                </td>
                                <td class="text-end pe-4">
                                    <div class="d-flex justify-content-end gap-2">
                                        <a href="{{ route('products.edit', $product->id) }}" 
                                           class="btn btn-outline-warning btn-sm rounded-3 px-3 shadow-sm" title="Edit Product">
                                            <i class="fas fa-edit me-1"></i> Edit
                                        </a>

                                        <form action="{{ route('products.destroy', $product->id) }}" method="POST"
                                            class="d-inline" onsubmit="return confirm('Are you sure you want to delete this product?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm rounded-3 px-3 shadow-sm" title="Delete Product">
                                                <i class="fas fa-trash-alt me-1"></i> Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
