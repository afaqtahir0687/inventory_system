<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Inventory System') }}</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8f9fa;
        }

        .navbar {
            background-color: #ffffff;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            padding: 0.8rem 1rem;
        }

        .navbar-brand {
            font-weight: 700;
            color: #0d6efd;
            display: flex;
            align-items: center;
        }

        .navbar-brand i {
            font-size: 1.5rem;
            margin-right: 0.5rem;
        }

        .nav-link {
            font-weight: 500;
            color: #495057;
            padding: 0.5rem 1rem !important;
            border-radius: 0.375rem;
            transition: all 0.2s ease;
        }

        .nav-link:hover,
        .nav-link.active {
            color: #0d6efd;
            background-color: rgba(13, 110, 253, 0.05);
        }

        .nav-link.active {
            font-weight: 600;
        }

        .btn-add {
            background-color: #0d6efd;
            color: white;
            font-weight: 600;
            padding: 0.5rem 1.25rem;
            border-radius: 0.5rem;
        }

        .btn-add:hover {
            background-color: #0b5ed7;
            color: white;
        }

        .main-content {
            padding-top: 2rem;
            padding-bottom: 3rem;
        }

        .card {
            border: none;
            border-radius: 0.75rem;
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        }

        .card-header {
            background-color: #fff;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            padding: 1.25rem;
            font-weight: 600;
        }
    </style>
    @stack('styles')
</head>

<body>

    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">
                <i class="fas fa-boxes-stacked"></i> INVENTORY
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-4">
                    @auth
                        <li class="nav-item border-end pe-2">
                            <a class="nav-link {{ request()->is('categories*') ? 'active' : '' }}"
                                href="{{ route('categories.index') }}">
                                <i class="fas fa-folder me-1"></i> Categories
                            </a>
                        </li>
                        <li class="nav-item border-end px-2">
                            <a class="nav-link {{ request()->is('products*') ? 'active' : '' }}"
                                href="{{ route('products.index') }}">
                                <i class="fas fa-cube me-1"></i> Products
                            </a>
                        </li>
                        <li class="nav-item ps-2">
                            <a class="nav-link {{ request()->is('invoices*') ? 'active' : '' }}"
                                href="{{ route('invoices.index') }}">
                                <i class="fas fa-file-invoice-dollar me-1"></i> Invoices
                            </a>
                        </li>
                    @endauth
                </ul>
                <div class="d-flex gap-3 align-items-center">
                    @auth
                        <div class="dropdown">
                            <button class="btn btn-add dropdown-toggle shadow-sm" type="button" data-bs-toggle="dropdown">
                                <i class="fas fa-plus me-1"></i> Quick Action
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                                <li><a class="dropdown-item py-2" href="{{ route('invoices.create') }}"><i
                                            class="fas fa-file-invoice me-2 text-primary"></i>New Invoice</a></li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li><a class="dropdown-item py-2" href="{{ route('products.create') }}"><i
                                            class="fas fa-box me-2 text-primary"></i>Add Product</a></li>
                                <li><a class="dropdown-item py-2" href="{{ route('categories.create') }}"><i
                                            class="fas fa-folder-plus me-2 text-primary"></i>Add Category</a></li>
                            </ul>
                        </div>

                        <div class="dropdown ms-2">
                            <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" role="button"
                                data-bs-toggle="dropdown">
                                <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center me-2"
                                    style="width: 32px; height: 32px; font-size: 0.8rem;">
                                    {{ substr(Auth::user()->name, 0, 1) }}
                                </div>
                                <span class="d-none d-md-inline">{{ Auth::user()->name }}</span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                                <li><a class="dropdown-item py-2" href="{{ route('profile.edit') }}"><i
                                            class="fas fa-user-circle me-2 text-muted"></i>Profile</a></li>
                                <li><a class="dropdown-item py-2" href="{{ route('dashboard') }}"><i
                                            class="fas fa-chart-line me-2 text-muted"></i>Dashboard</a></li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item py-2 text-danger">
                                            <i class="fas fa-sign-out-alt me-2"></i>Log Out
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="nav-link">Log in</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}"
                                class="btn btn-outline-primary btn-sm px-3 rounded-pill">Register</a>
                        @endif
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main class="container main-content">
        @isset($header)
            <div class="mb-4">
                {{ $header }}
            </div>
        @endisset

        @if (session('success'))
            <div id="success-alert"
                class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4 d-flex align-items-center py-2 px-3"
                role="alert">
                <i class="fas fa-check-circle me-2"></i>
                <div class="small fw-medium">
                    {{ session('success') }}
                </div>
                <button type="button" class="btn-close small" data-bs-dismiss="alert" aria-label="Close" style="padding: 0.75rem;"></button>
            </div>
        @endif

        @yield('content')

        @isset($slot)
            {{ $slot }}
        @endisset
    </main>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Auto-hide success alert after 3 seconds
        document.addEventListener('DOMContentLoaded', function () {
            const successAlert = document.getElementById('success-alert');
            if (successAlert) {
                setTimeout(function () {
                    const bsAlert = new bootstrap.Alert(successAlert);
                    bsAlert.close();
                }, 2000);
            }
        });
    </script>
    @stack('scripts')
</body>

</html>