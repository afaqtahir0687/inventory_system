<x-app-layout>
    <x-slot name="header">
        <h3 class="fw-bold mb-0">
            {{ __('Dashboard') }}
        </h3>
    </x-slot>

    <div class="py-4">
        <!-- Dashboard Statistics -->
        <div class="row g-4 mb-4">
            <div class="col-md-4">
                <div class="card shadow-sm border-0 rounded-4 bg-primary text-white p-3">
                    <div class="d-flex align-items-center">
                        <div class="bg-white bg-opacity-25 rounded-circle p-3 me-3">
                            <i class="fas fa-folder fs-3"></i>
                        </div>
                        <div>
                            <h6 class="mb-0 text-white-50">Total Categories</h6>
                            <h3 class="mb-0 fw-bold">{{ $categoriesCount }}</h3>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow-sm border-0 rounded-4 bg-success text-white p-3">
                    <div class="d-flex align-items-center">
                        <div class="bg-white bg-opacity-25 rounded-circle p-3 me-3">
                            <i class="fas fa-cube fs-3"></i>
                        </div>
                        <div>
                            <h6 class="mb-0 text-white-50">Total Products</h6>
                            <h3 class="mb-0 fw-bold">{{ $productsCount }}</h3>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow-sm border-0 rounded-4 bg-info text-white p-3">
                    <div class="d-flex align-items-center">
                        <div class="bg-white bg-opacity-25 rounded-circle p-3 me-3">
                            <i class="fas fa-file-invoice-dollar fs-3"></i>
                        </div>
                        <div>
                            <h6 class="mb-0 text-white-50">Total Invoices</h6>
                            <h3 class="mb-0 fw-bold">{{ $invoicesCount }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm border-0 rounded-4 p-4 p-md-5 bg-white">
            <div class="card-body">
                <h5 class="card-title fw-bold mb-3 text-primary">Quick Actions</h5>
                <p class="card-text text-muted">
                    {{ __("You're logged in to your Inventory System.") }}
                </p>
                <div class="row g-3 mt-2">
                    <div class="col-md-4">
                        <a href="{{ route('products.index') }}"
                            class="btn btn-outline-primary w-100 py-3 rounded-3 shadow-sm">
                            <i class="fas fa-cube d-block mb-2 fs-4"></i>
                            Manage Products
                        </a>
                    </div>
                    <div class="col-md-4">
                        <a href="{{ route('categories.index') }}"
                            class="btn btn-outline-primary w-100 py-3 rounded-3 shadow-sm">
                            <i class="fas fa-folder d-block mb-2 fs-4"></i>
                            Manage Categories
                        </a>
                    </div>
                    <div class="col-md-4">
                        <a href="{{ route('invoices.index') }}"
                            class="btn btn-outline-primary w-100 py-3 rounded-3 shadow-sm">
                            <i class="fas fa-file-invoice-dollar d-block mb-2 fs-4"></i>
                            View Invoices
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>